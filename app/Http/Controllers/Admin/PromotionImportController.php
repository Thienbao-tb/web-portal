<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Exception;

class PromotionImportController extends Controller
{
    public function syncPromotions()
    {
        DB::beginTransaction();

        try {
            $allPromotions = [];
            $page = 1;
            $totalPages = 1;

            // Lặp qua tất cả các trang
            do {
                $response = Http::withHeaders([
                    'X-API-KEY' => 'gszjgproqj4nivesvgs4564zjgproqjnivesv'
                ])->get('https://erp.kimdopharma.com/api/promotions', [
                    'page' => $page
                ]);

                if (!$response->successful()) {
                    throw new Exception('Không thể kết nối đến API');
                }

                $result = $response->json();

                if (empty($result['success']) || empty($result['data'])) {
                    break; // Không có dữ liệu thì dừng
                }

                // Gộp dữ liệu từ trang hiện tại
                $allPromotions = array_merge($allPromotions, $result['data']);

                // Lấy thông tin phân trang
                if (isset($result['pagination'])) {
                    $totalPages = $result['pagination']['total_pages'];
                    $page++;
                } else {
                    break;
                }
            } while ($page <= $totalPages);

            if (empty($allPromotions)) {
                throw new Exception('Không có dữ liệu từ API');
            }

            $count = 0;

            foreach ($allPromotions as $promotion) {

                $promotion_id   = $promotion['id'];
                $promotionType = $promotion['type']['value'];

                /** ======================
                 *  1. SAVE PROMOTION
                 *  ====================== */
                $promotionData = [
                    'promotion_id'   => $promotion_id,
                    'name'           => $promotion['name'],
                    'promotion_code' => $promotion['code'],
                    'start_date'     => $promotion['date_range']['start'],
                    'end_date'       => $promotion['date_range']['end'],
                    'customer_group' => json_encode(
                        match ($promotion['scope']['type']) {
                            'specific' => [],
                            'all'      => ['all'],
                            'group'    => $promotion['scope']['groups'] ?? [],
                            default    => ['all'],
                        }
                    ),
                    'customer_ids'   => json_encode($promotion['scope']['customer_ids'] ?? []),
                    'mode'           => $promotion['mode'],
                    'status'         => $promotion['status']['value'], // 1: Đang hoạt động ; 2 Ngừng hoạt động
                    'is_stackable'   => $promotion['is_stackable'],
                    'promotion_type' => $promotionType,
                    'attachment'     => null,
                    'created'        => $promotion['created_at'],
                    'created_by'     => $promotion['created_by'],
                    'deleted'        => 0,
                    'note'           => $promotion['note'],
                    'warehouse_id'   => $promotion['warehouse_id']
                ];
                $exists = DB::table('scodeweb_promotions')
                    ->where('promotion_id', $promotion_id)
                    ->exists();

                if ($exists) {
                    DB::table('scodeweb_promotions')
                        ->where('promotion_id', $promotion_id)
                        ->update($promotionData);
                } else {
                    DB::table('scodeweb_promotions')->insert($promotionData);
                }

                /** ======================
                 *  2. DELETE OLD DATA
                 *  ====================== */
                if ($promotionType === 'product') {

                    DB::table('scodeweb_promotion_gifts')
                        ->whereIn('level_id', function ($q) use ($promotion_id) {
                            $q->select('level_id')
                                ->from('scodeweb_promotion_levels')
                                ->where('promotion_id', $promotion_id);
                        })->delete();

                    DB::table('scodeweb_promotion_levels')
                        ->where('promotion_id', $promotion_id)
                        ->delete();

                    DB::table('scodeweb_promotion_products')
                        ->where('promotion_id', $promotion_id)
                        ->delete();
                } else {

                    DB::table('scodeweb_promotion_gifts')
                        ->whereIn('level_id', function ($q) use ($promotion_id) {
                            $q->select('total_level_id')
                                ->from('scodeweb_promotion_total_levels')
                                ->where('promotion_id', $promotion_id);
                        })->delete();

                    DB::table('scodeweb_promotion_total_levels')
                        ->where('promotion_id', $promotion_id)
                        ->delete();

                    DB::table('scodeweb_promotion_total_products')
                        ->where('promotion_id', $promotion_id)
                        ->delete();
                }

                /** ======================
                 *  3. SAVE ITEMS
                 *  ====================== */
                if (!empty($promotion['details']['items'])) {
                    foreach ($promotion['details']['items'] as $item) {

                        $table = $promotionType === 'product'
                            ? 'scodeweb_promotion_products'
                            : 'scodeweb_promotion_total_products';

                        DB::table($table)->insert([
                            'promotion_id' => $promotion_id,
                            'product_id'   => $item['product_id'],
                            'product_name' => $item['product_name']
                        ]);
                    }
                }

                /** ======================
                 *  4. SAVE LEVELS + GIFTS
                 *  ====================== */
                foreach ($promotion['details']['levels'] ?? [] as $level) {

                    if ($promotionType === 'product') {

                        DB::table('scodeweb_promotion_levels')->insert([
                            'level_id'         => $level['id'],
                            'promotion_id'     => $promotion_id,
                            'product_id'       => $level['item']['product_id'],
                            'product_name'       => $level['item']['product_name'],
                            'product_code'       => $level['item']['product_code'],
                            'quantity'         => $level['condition']['quantity'],
                            'operator'         => $level['condition']['operator'],
                            'discount_percent' => $level['discount']['percent'],
                            'discount_amount'  => $level['discount']['amount'],
                            'gift_mode'        => $level['gift_mode'],
                            'max_gift_times'   => $level['max_gift_times'] ?? null,
                            'original_price'   => $level['original_price'] ?? null,
                            'custom_price'     => $level['custom_price'] ?? null
                        ]);
                        $levelKey = $level['id'];
                    } else {
                        DB::table('scodeweb_promotion_total_levels')->insert([
                            'total_level_id' => $level['id'],
                            'promotion_id'  => $promotion_id,
                            'min_total'     => $level['condition']['min_total'] ?? 0,
                            'max_total'     => $level['condition']['max_total'],
                            'discount'      => $level['discount'],
                            'gift_mode'     => $level['gift_mode']
                        ]);

                        $levelKey = $level['id'];
                    }

                    // gifts
                    foreach ($level['gifts'] ?? [] as $gift) {
                        DB::table('scodeweb_promotion_gifts')->insert([
                            'gift_id'   => $gift['id'] ?? 0,
                            'level_id'  => $levelKey,
                            'name'      => $gift['name'],
                            'product_id' => $gift['product_id'],
                            'quantity'  => $gift['quantity'],
                            'price'     => $gift['price'],
                            'is_choice' => $gift['is_choice'] ? 1 : 0,
                            'type'      => $gift['type']
                        ]);
                    }
                }

                $count++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Đã đồng bộ {$count} khuyến mãi từ {$totalPages} trang",
                'total'   => $count,
                'pages'   => $totalPages
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
