<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Nếu là AJAX request thì trả về JSON
            if ($request->ajax()) {
                $promotionsData = $this->getPromotions($request);

                if (!$promotionsData['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => $promotionsData['message'] ?? 'Có lỗi xảy ra khi tải dữ liệu'
                    ]);
                }

                // Render HTML for table body
                $html = view('customer.promotions.partials.table-rows', [
                    'promotions' => $promotionsData['data'],
                    'pagination' => $promotionsData['pagination']
                ])->render();

                return response()->json([
                    'success' => true,
                    'html' => $html,
                    'pagination_data' => [
                        'current_page' => $promotionsData['pagination']['page'],
                        'per_page' => $promotionsData['pagination']['per_page'],
                        'total' => $promotionsData['pagination']['total'],
                        'last_page' => $promotionsData['pagination']['total_pages']
                    ]
                ]);
            }

            // Nếu là request thường thì trả về view
            $promotionsData = $this->getPromotions($request);

            return view('customer.promotions.index', [
                'promotions' => $promotionsData['data'] ?? [],
                'pagination' => $promotionsData['pagination'] ?? null,
                'error' => !$promotionsData['success'] ? ($promotionsData['message'] ?? 'Có lỗi xảy ra') : null
            ]);
        } catch (\Exception $e) {
            Log::error('Error in PromotionController@index: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi tải dữ liệu'
                ]);
            }

            return view('customer.promotions.index', [
                'promotions' => [],
                'pagination' => null,
                'error' => 'Có lỗi xảy ra khi tải dữ liệu'
            ]);
        }
    }

    /**
     * Lấy dữ liệu promotions trực tiếp từ database
     */
    private function getPromotions(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);

            // Query chính
            $query = DB::table('scodeweb_promotions as p')
                ->where('p.deleted', 0)
                ->where('p.show_in_customer_web', 1);

            // Add search parameter
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('p.name', 'LIKE', '%' . $search . '%')
                        ->orWhere('p.promotion_code', 'LIKE', '%' . $search . '%');
                });
            }

            // Add type filter
            if ($request->filled('filter_type')) {
                $query->where('p.promotion_type', $request->input('filter_type'));
            }

            // Add status filter
            if ($request->filled('filter_status')) {
                $statusMap = [
                    'active' => 1,
                    'inactive' => 0
                ];

                if (isset($statusMap[$request->input('filter_status')])) {
                    $query->where('p.status', $statusMap[$request->input('filter_status')]);
                }
            }

            // Add date filters
            if ($request->filled('date_from')) {
                $query->where('p.start_date', '>=', $request->input('date_from'));
            }

            if ($request->filled('date_to')) {
                $query->where('p.end_date', '<=', $request->input('date_to'));
            }

            // Đếm tổng số bản ghi
            $total = $query->count();

            // Phân trang
            $promotions = $query
                ->leftJoin('warehouse as w', 'p.warehouse_id', '=', 'w.id')
                ->select('p.*', 'w.name as warehouse_name')
                ->orderBy('p.created', 'desc')
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            // Format dữ liệu
            $data = [];
            foreach ($promotions as $promotion) {
                $data[] = $this->formatPromotion($promotion);
            }

            return [
                'success' => true,
                'data' => $data,
                'pagination' => [
                    'page' => (int)$page,
                    'per_page' => (int)$perPage,
                    'total' => $total,
                    'total_pages' => ceil($total / $perPage)
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Error in getPromotions: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage(),
                'data' => [],
                'pagination' => null
            ];
        }
    }

    /**
     * Format promotion data
     */
    private function formatPromotion($promotion)
    {
        // Xác định type
        $type = [
            'value' => $promotion->promotion_type,
            'label' => $promotion->promotion_type == 'product' ? 'Khuyến mãi sản phẩm' : 'Khuyến mãi hóa đơn'
        ];

        // Xác định status
        $status = [
            'value' => (int)$promotion->status,
            'label' => ((int)$promotion->status === 1) ? 'Đang áp dụng' : 'Ngừng áp dụng'
        ];

        $formattedPromotion = [
            'id' => $promotion->promotion_id,
            'name' => $promotion->name,
            'code' => $promotion->promotion_code,
            'type' => $type,
            'status' => $status,
            'date_range' => [
                'start' => $promotion->start_date,
                'end' => $promotion->end_date
            ],
            'note' => $promotion->note ?? '',
            'warehouse_name' => $promotion->warehouse_name ?? null
        ];

        // Add status display
        $formattedPromotion['status_display'] = $this->getStatusDisplay($formattedPromotion);

        return $formattedPromotion;
    }

    /**
     * Get display status for promotion
     */
    private function getStatusDisplay($promotion)
    {
        $now = now();
        $startDate = isset($promotion['date_range']['start']) ? \Carbon\Carbon::parse($promotion['date_range']['start']) : null;
        $endDate = isset($promotion['date_range']['end']) ? \Carbon\Carbon::parse($promotion['date_range']['end']) : null;
        $status = $promotion['status']['value'] ?? 0;

        // Check if expired
        if ($endDate && $endDate->lt($now)) {
            return [
                'class' => 'badge-promotion-expired',
                'label' => 'Đã hết hạn'
            ];
        }

        // Check if upcoming
        if ($startDate && $startDate->gt($now)) {
            return [
                'class' => 'badge-promotion-upcoming',
                'label' => 'Sắp diễn ra'
            ];
        }

        // Check if active
        if ($status == 1 && $startDate && $startDate->lte($now) && (!$endDate || $endDate->gte($now))) {
            return [
                'class' => 'badge-promotion-active',
                'label' => 'Đang áp dụng'
            ];
        }

        // Inactive
        return [
            'class' => 'badge-promotion-inactive',
            'label' => 'Ngừng áp dụng'
        ];
    }

    /**
     * Get promotion detail
     */
    public function detail($id)
    {
        try {
            // Get promotion basic info
            $promotion = DB::table('scodeweb_promotions as p')
                ->leftJoin('warehouse as w', 'p.warehouse_id', '=', 'w.id')
                ->select('p.*', 'w.name as warehouse_name')
                ->where('p.promotion_id', $id)
                ->where('p.deleted', 0)
                ->where('p.show_in_customer_web', 1)
                ->first();

            if (!$promotion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy chương trình khuyến mãi'
                ]);
            }

            $data = $this->formatPromotionDetail($promotion);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error in detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải chi tiết'
            ]);
        }
    }

    /**
     * Format promotion detail with levels and items
     */
    private function formatPromotionDetail($promotion)
    {
        $formatted = $this->formatPromotion($promotion);

        // Get details based on type
        if ($promotion->promotion_type === 'product') {
            $formatted['details'] = $this->getProductPromotionDetails($promotion->promotion_id);
        } else {
            $formatted['details'] = $this->getTotalPromotionDetails($promotion->promotion_id);
        }

        return $formatted;
    }

    /**
     * Get product promotion details
     */
    private function getProductPromotionDetails($promotionId)
    {
        // Get levels
        $levels = DB::table('scodeweb_promotion_levels')
            ->where('promotion_id', $promotionId)
            ->orderBy('quantity', 'asc')
            ->get();

        $formattedLevels = [];
        foreach ($levels as $level) {
            $formattedLevels[] = $this->formatProductLevel($level, $promotionId);
        }

        // Get items (products)
        $products = DB::table('scodeweb_promotion_products')
            ->where('promotion_id', $promotionId)
            ->get();

        $formattedProducts = [];
        foreach ($products as $product) {
            $formattedProducts[] = [
                'product_id' => $product->product_id,
                'product_name' => $product->product_name
            ];
        }

        return [
            'levels' => $formattedLevels,
            'items' => $formattedProducts
        ];
    }

    /**
     * Format product level
     */
    private function formatProductLevel($level, $promotionId)
    {
        // Format condition
        $condition = [
            'quantity' => $level->quantity,
            'operator' => $level->operator ?? '>='
        ];

        // Format discount
        $discount = [
            'percent' => (float)($level->discount_percent ?? 0),
            'amount' => (float)($level->discount_amount ?? 0)
        ];

        // Get gifts
        $gifts = DB::table('scodeweb_promotion_gifts as g')
            ->where('g.level_id', $level->level_id)
            ->where('g.type', 'product')
            ->whereExists(function ($query) use ($promotionId) {
                $query->select(DB::raw(1))
                    ->from('scodeweb_promotion_levels as l')
                    ->whereRaw('l.level_id = g.level_id')
                    ->where('l.promotion_id', $promotionId);
            })
            ->get();

        $formattedGifts = [];
        foreach ($gifts as $gift) {
            $formattedGifts[] = [
                'id' => $gift->gift_id ?? 0,
                'name' => $gift->name,
                'product_id' => $gift->product_id,
                'quantity' => $gift->quantity,
                'price' => (float)$gift->price,
                'is_choice' => (bool)$gift->is_choice,
                'type' => $gift->type
            ];
        }

        return [
            'id' => $level->level_id,
            'item' => [
                'product_id' => $level->product_id,
                'product_name' => $level->product_name,
                'product_code' => $level->product_code
            ],
            'condition' => $condition,
            'discount' => $discount,
            'gift_mode' => $level->gift_mode ?? 'none',
            'max_gift_times' => $level->max_gift_times ?? null,
            'original_price' => $level->original_price ?? null,
            'custom_price' => $level->custom_price ?? null,
            'gifts' => $formattedGifts
        ];
    }

    /**
     * Get total promotion details
     */
    private function getTotalPromotionDetails($promotionId)
    {
        // Get levels
        $levels = DB::table('scodeweb_promotion_total_levels')
            ->where('promotion_id', $promotionId)
            ->orderBy('min_total', 'asc')
            ->get();

        $formattedLevels = [];
        foreach ($levels as $level) {
            $formattedLevels[] = $this->formatTotalLevel($level, $promotionId);
        }

        // Get items (products)
        $products = DB::table('scodeweb_promotion_total_products')
            ->where('promotion_id', $promotionId)
            ->get();

        $formattedProducts = [];
        foreach ($products as $product) {
            $formattedProducts[] = [
                'product_id' => $product->product_id,
                'product_name' => $product->product_name
            ];
        }

        return [
            'levels' => $formattedLevels,
            'items' => $formattedProducts
        ];
    }

    /**
     * Format total level
     */
    private function formatTotalLevel($level, $promotionId)
    {
        // Format condition
        $condition = [
            'min_total' => (float)($level->min_total ?? 0),
            'max_total' => $level->max_total ? (float)$level->max_total : null
        ];

        // Get gifts
        $gifts = DB::table('scodeweb_promotion_gifts as g')
            ->where('g.level_id', $level->total_level_id)
            ->where('g.type', 'total')
            ->whereExists(function ($query) use ($promotionId) {
                $query->select(DB::raw(1))
                    ->from('scodeweb_promotion_total_levels as tl')
                    ->whereRaw('tl.total_level_id = g.level_id')
                    ->where('tl.promotion_id', $promotionId);
            })
            ->get();

        $formattedGifts = [];
        foreach ($gifts as $gift) {
            $formattedGifts[] = [
                'id' => $gift->gift_id ?? 0,
                'name' => $gift->name,
                'product_id' => $gift->product_id,
                'quantity' => $gift->quantity,
                'price' => (float)$gift->price,
                'is_choice' => (bool)$gift->is_choice,
                'type' => $gift->type
            ];
        }

        return [
            'id' => $level->total_level_id,
            'condition' => $condition,
            'discount' => (float)$level->discount,
            'gift_mode' => $level->gift_mode ?? 'none',
            'gifts' => $formattedGifts
        ];
    }
}
