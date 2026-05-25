<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class PromotionSyncController extends Controller
{
    /**
     * Đồng bộ khuyến mãi từ Server A
     * POST /api/promotions/sync
     */
    public function sync(Request $request)
    {
        $requestId = uniqid('SYNC_', true);

        // Validation
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:insert,update,delete',
            'data' => 'required|array',
            'data.id' => 'required|integer',
        ]);

        if ($validator->fails()) {


            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 400);
        }



        $action = $request->input('action');
        $data = $request->input('data');



        DB::beginTransaction();


        try {
            $startTime = microtime(true);

            switch ($action) {
                case 'insert':

                    $result = $this->insertPromotion($data, $requestId);
                    break;

                case 'update':

                    $result = $this->updatePromotion($data, $requestId);
                    break;

                case 'delete':

                    $result = $this->deletePromotion($data['id'], $requestId);
                    break;

                default:
                    throw new \Exception('Action không hợp lệ');
            }

            $executionTime = round((microtime(true) - $startTime) * 1000, 2);

            DB::commit();



            return response()->json([
                'success' => true,
                'message' => 'Đồng bộ thành công',
                'action' => $action,
                'promotion_id' => $data['id'],
                'request_id' => $requestId
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();



            Log::info("========== KẾT THÚC ĐỒNG BỘ THẤT BẠI ==========", [
                'request_id' => $requestId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Đồng bộ thất bại: ' . $e->getMessage(),
                'request_id' => $requestId
            ], 500);
        }
    }

    /**
     * Thêm mới khuyến mãi
     */
    private function insertPromotion($data, $requestId)
    {


        // Kiểm tra promotion đã tồn tại chưa
        $exists = DB::table('scodeweb_promotions')
            ->where('promotion_id', $data['id'])
            ->exists();

        if ($exists) {

            return $this->updatePromotion($data, $requestId);
        }





        $scopeData = $this->prepareCustomerScope($data['scope']);



        // Chuẩn bị dữ liệu insert
        $insertData = [
            'promotion_id' => $data['id'],
            'name' => $data['name'],
            'promotion_code' => $data['code'],
            'start_date' => $data['date_range']['start'],
            'end_date' => $data['date_range']['end'],
            'customer_group' => $scopeData['customer_group'],
            'customer_ids' => $scopeData['customer_ids'],
            'mode' => $data['mode'] ?? null,
            'status' => $data['status']['value'],
            'is_stackable' => $data['is_stackable'] ?? 0,
            'promotion_type' => $data['type']['value'],
            'attachment' => null,
            'note' => $data['note'] ?? null,
            'warehouse_id' => $data['warehouse_id'] ?? null,
            'created' => $data['created_at'] ?? now(),
            'created_by' => $data['created_by'] ?? null,
            'deleted' => 0
        ];



        $promotionDbId = DB::table('scodeweb_promotions')->insertGetId($insertData);



        $type = $data['type']['value'];

        // Insert products
        if (!empty($data['details']['items'])) {


            $this->syncPromotionProducts(
                $data['id'],
                $data['details']['items'],
                $type,
                $requestId
            );
        } else {
            Log::info("ℹ️ [INSERT] Không có products để đồng bộ", [
                'request_id' => $requestId
            ]);
        }

        // Insert levels và gifts
        if (!empty($data['details']['levels'])) {


            $this->syncPromotionLevels(
                $data['id'],
                $data['details']['levels'],
                $type,
                $requestId
            );
        } else {
        }



        return $promotionDbId;
    }

    /**
     * Cập nhật khuyến mãi
     */
    private function updatePromotion($data, $requestId)
    {


        // Lấy promotion_id trong DB
        $promotion = DB::table('scodeweb_promotions')
            ->where('promotion_id', $data['id'])
            ->first();

        if (!$promotion) {
            Log::warning("⚠️ [UPDATE] Promotion không tồn tại, chuyển sang INSERT", [
                'request_id' => $requestId,
                'promotion_id' => $data['id']
            ]);
            return $this->insertPromotion($data, $requestId);
        }


        $scopeData = $this->prepareCustomerScope($data['scope']);

        // Chuẩn bị dữ liệu update
        $updateData = [
            'name' => $data['name'],
            'promotion_code' => $data['code'],
            'start_date' => $data['date_range']['start'],
            'end_date' => $data['date_range']['end'],
            'customer_group' => $scopeData['customer_group'],
            'customer_ids' => $scopeData['customer_ids'],
            'mode' => $data['mode'] ?? null,
            'status' => $data['status']['value'],
            'is_stackable' => $data['is_stackable'] ?? 0,
            'promotion_type' => $data['type']['value'],
            'created_by' => $data['created_by'] ?? null,
            'note' => $data['note'] ?? null,
            'warehouse_id' => $data['warehouse_id'] ?? null
        ];



        DB::table('scodeweb_promotions')
            ->where('id', $promotion->id)
            ->update($updateData);



        // Xóa dữ liệu cũ


        $this->deletePromotionRelations($data['id'], $data['type']['value'], $requestId);

        // Insert lại products và levels mới
        if (!empty($data['details']['items'])) {


            $this->syncPromotionProducts(
                $data['id'],
                $data['details']['items'],
                $data['type']['value'],
                $requestId
            );
        } else {
            Log::info("ℹ️ [UPDATE] Không có products để đồng bộ", [
                'request_id' => $requestId
            ]);
        }

        if (!empty($data['details']['levels'])) {


            $this->syncPromotionLevels(
                $data['id'],
                $data['details']['levels'],
                $data['type']['value'],
                $requestId
            );
        } else {
            Log::info("ℹ️ [UPDATE] Không có levels để đồng bộ", [
                'request_id' => $requestId
            ]);
        }



        return $promotion->id;
    }

    /**
     * Xóa khuyến mãi (soft delete)
     */
    private function deletePromotion($promotionId, $requestId)
    {


        $promotion = DB::table('scodeweb_promotions')
            ->where('promotion_id', $promotionId)
            ->first();

        if (!$promotion) {

            throw new \Exception('Không tìm thấy promotion');
        }





        $this->deletePromotionRelations(
            $promotion->promotion_id,
            $promotion->promotion_type,
            $requestId
        );

        // Soft delete promotion


        DB::table('scodeweb_promotions')
            ->where('id', $promotion->id)
            ->update(['deleted' => 1]);



        return true;
    }

    /**
     * Chuẩn bị dữ liệu customer scope
     */
    private function prepareCustomerScope($scope)
    {
        $type = $scope['type'] ?? 'all';

        $customerGroup = match ($type) {
            'specific' => [],
            'all' => ['all'],
            'group' => $scope['groups'] ?? [],
            default => ['all'],
        };

        $customerIds = $scope['customer_ids'] ?? [];

        return [
            'customer_group' => json_encode($customerGroup),
            'customer_ids' => json_encode($customerIds)
        ];
    }

    /**
     * Đồng bộ sản phẩm của khuyến mãi
     */
    private function syncPromotionProducts($promotion_id, $items, $type, $requestId)
    {
        $table = $type === 'total'
            ? 'scodeweb_promotion_total_products'
            : 'scodeweb_promotion_products';



        foreach ($items as $index => $item) {
            $productData = [
                'promotion_id' => $promotion_id,
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name']
            ];



            DB::table($table)->insert($productData);
        }
    }

    /**
     * Đồng bộ levels và gifts
     */
    private function syncPromotionLevels($promotion_id, $levels, $type, $requestId)
    {


        foreach ($levels as $index => $level) {
            $remoteLevelId = $level['id'] ?? null;



            if ($type === 'total') {
                // Promotion theo hóa đơn
                $levelData = [
                    'total_level_id' => $remoteLevelId,
                    'promotion_id' => $promotion_id,
                    'min_total' => $level['condition']['min_total'] ?? 0,
                    'max_total' => $level['condition']['max_total'] ?? null,
                    'discount' => $level['discount'] ?? 0,
                    'gift_mode' => $level['gift_mode'] ?? 'none'
                ];



                $levelDbId = DB::table('scodeweb_promotion_total_levels')
                    ->insertGetId($levelData);
            } else {
                // Promotion theo sản phẩm
                $levelData = [
                    'level_id' => $remoteLevelId,
                    'promotion_id' => $promotion_id,
                    'product_id' => $level['item']['product_id'] ?? null,
                    'product_name' => $level['item']['product_name'] ?? null,
                    'product_code' => $level['item']['product_code'] ?? null,
                    'quantity' => $level['condition']['quantity'] ?? 0,
                    'operator' => $level['condition']['operator'] ?? '>=',
                    'discount_percent' => $level['discount']['percent'] ?? null,
                    'discount_amount' => $level['discount']['amount'] ?? null,
                    'gift_mode' => $level['gift_mode'] ?? 'none',
                    'max_gift_times' => $level['max_gift_times'] ?? null,
                    'original_price' => $level['original_price'] ?? null,
                    'custom_price' => $level['custom_price'] ?? null
                ];



                $levelDbId = DB::table('scodeweb_promotion_levels')
                    ->insertGetId($levelData);
            }



            // Insert gifts
            if (!empty($level['gifts'])) {
                Log::info("    🎁 Có " . count($level['gifts']) . " gifts cần đồng bộ", [
                    'request_id' => $requestId,
                    'remote_level_id' => $remoteLevelId
                ]);

                $this->syncGifts($remoteLevelId, $level['gifts'], $requestId);
            } else {
                Log::info("    ℹ️ Level này không có gifts", [
                    'request_id' => $requestId
                ]);
            }
        }
    }

    /**
     * Đồng bộ quà tặng
     */
    private function syncGifts($remoteLevelId, $gifts, $requestId)
    {


        foreach ($gifts as $index => $gift) {
            $giftData = [
                'gift_id' => $gift['id'] ?? 0,
                'level_id' => $remoteLevelId,
                'name' => $gift['name'] ?? null,
                'product_id' => $gift['product_id'] ?? null,
                'quantity' => $gift['quantity'] ?? 0,
                'price' => $gift['price'] ?? 0,
                'is_choice' => !empty($gift['is_choice']) ? 1 : 0,
                'type' => $gift['type'] ?? null
            ];



            DB::table('scodeweb_promotion_gifts')->insert($giftData);
        }
    }

    /**
     * Xóa các bảng liên quan
     */
    private function deletePromotionRelations($promotion_id, $type, $requestId)
    {


        if ($type === 'total') {
            // Đếm số lượng trước khi xóa
            $giftCount = DB::table('scodeweb_promotion_gifts')
                ->whereIn('level_id', function ($q) use ($promotion_id) {
                    $q->select('total_level_id')
                        ->from('scodeweb_promotion_total_levels')
                        ->where('promotion_id', $promotion_id);
                })->count();



            DB::table('scodeweb_promotion_gifts')
                ->whereIn('level_id', function ($q) use ($promotion_id) {
                    $q->select('total_level_id')
                        ->from('scodeweb_promotion_total_levels')
                        ->where('promotion_id', $promotion_id);
                })->delete();

            $levelCount = DB::table('scodeweb_promotion_total_levels')
                ->where('promotion_id', $promotion_id)
                ->count();



            DB::table('scodeweb_promotion_total_levels')
                ->where('promotion_id', $promotion_id)
                ->delete();

            $productCount = DB::table('scodeweb_promotion_total_products')
                ->where('promotion_id', $promotion_id)
                ->count();



            DB::table('scodeweb_promotion_total_products')
                ->where('promotion_id', $promotion_id)
                ->delete();
        } else {
            // Đếm số lượng trước khi xóa
            $giftCount = DB::table('scodeweb_promotion_gifts')
                ->whereIn('level_id', function ($q) use ($promotion_id) {
                    $q->select('level_id')
                        ->from('scodeweb_promotion_levels')
                        ->where('promotion_id', $promotion_id);
                })->count();



            DB::table('scodeweb_promotion_gifts')
                ->whereIn('level_id', function ($q) use ($promotion_id) {
                    $q->select('level_id')
                        ->from('scodeweb_promotion_levels')
                        ->where('promotion_id', $promotion_id);
                })->delete();

            $levelCount = DB::table('scodeweb_promotion_levels')
                ->where('promotion_id', $promotion_id)
                ->count();



            DB::table('scodeweb_promotion_levels')
                ->where('promotion_id', $promotion_id)
                ->delete();

            $productCount = DB::table('scodeweb_promotion_products')
                ->where('promotion_id', $promotion_id)
                ->count();



            DB::table('scodeweb_promotion_products')
                ->where('promotion_id', $promotion_id)
                ->delete();
        }
    }
}

/**
 * Route đăng ký (thêm vào file routes/api.php):
 *
 * Route::post('/promotions/sync', [PromotionSyncController::class, 'sync'])
 *     ->middleware('api.token'); // Nên thêm middleware xác thực
 */
