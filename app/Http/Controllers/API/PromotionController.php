<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{
    /**
     * Lấy danh sách khuyến mãi
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            // Lấy các tham số từ request
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $warehouseId = $request->input('warehouse_id');
            $status = $request->input('status');
            $showInInternalApp = $request->input('show_in_internal_app');
            $showInCustomerApp = $request->input('show_in_customer_app');
            $showInCustomerWeb = $request->input('show_in_customer_web');
            $search = $request->input('search');
            $promotionType = $request->input('promotion_type');
            $startDateFrom = $request->input('start_date_from');
            $endDateTo = $request->input('end_date_to');

            // Query chính
            $query = DB::table('scodeweb_promotions as p')
                ->where('p.deleted', 0);

            // Lọc theo warehouse_id nếu có
            if ($warehouseId) {
                $query->where('p.warehouse_id', $warehouseId);
            }

            // Lọc theo status nếu có
            if ($status !== null) {
                $query->where('p.status', $status);
            }

            // Lọc theo show_in_internal_app
            if ($showInInternalApp !== null) {
                $query->where('p.show_in_internal_app', (int)$showInInternalApp);
            }

            // Lọc theo show_in_customer_app
            if ($showInCustomerApp !== null) {
                $query->where('p.show_in_customer_app', (int)$showInCustomerApp);
            }

            // Lọc theo show_in_customer_web
            if ($showInCustomerWeb !== null) {
                $query->where('p.show_in_customer_web', (int)$showInCustomerWeb);
            }

            // Lọc theo promotion_type
            if ($promotionType) {
                $query->where('p.promotion_type', $promotionType);
            }

            // Lọc theo ngày bắt đầu (từ ngày)
            if ($startDateFrom) {
                $query->where('p.start_date', '>=', $startDateFrom);
            }

            // Lọc theo ngày kết thúc (đến ngày)
            if ($endDateTo) {
                $query->where('p.end_date', '<=', $endDateTo);
            }

            // Tìm kiếm theo name hoặc code
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('p.name', 'LIKE', '%' . $search . '%')
                        ->orWhere('p.promotion_code', 'LIKE', '%' . $search . '%');
                });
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

            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => $data,
                'pagination' => [
                    'page' => (int)$page,
                    'per_page' => (int)$perPage,
                    'total' => $total,
                    'total_pages' => ceil($total / $perPage)
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => [],
                'pagination' => null
            ], 500);
        }
    }

    /**
     * Format dữ liệu khuyến mãi
     *
     * @param object $promotion
     * @return array
     */
    private function formatPromotion($promotion)
    {
        // Xác định type
        $type = [
            'value' => $promotion->promotion_type,
            'label' => $promotion->promotion_type == 'product' ? 'Khuyến mãi sản phẩm' : 'Khuyến mãi hóa đơn'
        ];

        // Xác định scope (theo đúng cấu trúc trong PromotionImportController)
        $scope = $this->getPromotionScope($promotion);

        // Xác định status
        $statusValue = (int) $promotion->status;

        $status = [
            'value' => $statusValue,
            'label' => $this->getStatusLabel($promotion)
        ];

        // Lấy chi tiết levels và items
        $details = $this->getPromotionDetails($promotion);

        // Thông tin hiển thị
        $displaySettings = [
            'show_in_internal_app' => (bool)($promotion->show_in_internal_app ?? 0),
            'show_in_customer_app' => (bool)($promotion->show_in_customer_app ?? 0),
            'show_in_customer_web' => (bool)($promotion->show_in_customer_web ?? 0)
        ];

        return [
            'id' => $promotion->promotion_id,
            'name' => $promotion->name,
            'code' => $promotion->promotion_code,
            'type' => $type,
            'scope' => $scope,
            'status' => $status,
            'date_range' => [
                'start' => $promotion->start_date,
                'end' => $promotion->end_date
            ],
            'mode' => $promotion->mode,
            'warehouse_id' => $promotion->warehouse_id,
            'warehouse_name' => $promotion->warehouse_name ?? null,
            'note' => $promotion->note ?? '',
            'content' => $promotion->content ?? '',
            'image_path' => $promotion->image_path ?? null,
            'is_stackable' => (bool)$promotion->is_stackable,
            'display_settings' => $displaySettings,
            'created_by' => $promotion->created_by,
            'created_at' => $promotion->created,
            'details' => $details
        ];
    }

    /**
     * Lấy thông tin scope của khuyến mãi (theo đúng logic PromotionImportController)
     *
     * @param object $promotion
     * @return array
     */
    private function getPromotionScope($promotion)
    {
        $customerGroup = $promotion->customer_group ? json_decode($promotion->customer_group, true) : [];
        $customerIds = $promotion->customer_ids ? json_decode($promotion->customer_ids, true) : [];

        // Kiểm tra có phải "all" không
        if (!empty($customerGroup) && in_array('all', $customerGroup)) {
            return [
                'type' => 'all',
                'label' => 'Tất cả khách hàng',
                'groups' => [],
                'customer_ids' => []
            ];
        }

        // Nếu có customer_group (không phải "all")
        if (!empty($customerGroup)) {
            return [
                'type' => 'group',
                'label' => 'Nhóm khách hàng (' . count($customerGroup) . ' nhóm)',
                'groups' => $customerGroup,
                'customer_ids' => []
            ];
        }

        // Nếu có customer_ids (type = 'specific')
        if (!empty($customerIds)) {
            return [
                'type' => 'specific',
                'label' => 'Khách hàng cụ thể (' . count($customerIds) . ' khách)',
                'groups' => [],
                'customer_ids' => $customerIds
            ];
        }

        // Mặc định: tất cả khách hàng
        return [
            'type' => 'all',
            'label' => 'Tất cả khách hàng',
            'groups' => [],
            'customer_ids' => []
        ];
    }

    /**
     * Xác định label status
     *
     * @param object $promotion
     * @return string
     */
    private function getStatusLabel($promotion)
    {
        return ((int)$promotion->status === 1)
            ? 'Đang áp dụng'
            : 'Ngừng áp dụng';
    }

    /**
     * Lấy chi tiết levels và items của khuyến mãi
     *
     * @param object $promotion
     * @return array
     */
    private function getPromotionDetails($promotion)
    {
        if ($promotion->promotion_type == 'product') {
            return $this->getProductPromotionDetails($promotion);
        } else {
            return $this->getTotalPromotionDetails($promotion);
        }
    }

    /**
     * Lấy chi tiết khuyến mãi sản phẩm
     *
     * @param object $promotion
     * @return array
     */
    private function getProductPromotionDetails($promotion)
    {
        // Lấy levels
        $levels = DB::table('scodeweb_promotion_levels')
            ->where('promotion_id', $promotion->promotion_id)
            ->orderBy('quantity', 'asc')
            ->get();

        $formattedLevels = [];
        foreach ($levels as $level) {
            $formattedLevels[] = $this->formatProductLevel($level, $promotion->promotion_id);
        }

        // Lấy items (products)
        $products = DB::table('scodeweb_promotion_products')
            ->where('promotion_id', $promotion->promotion_id)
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
     * Format level của khuyến mãi sản phẩm
     *
     * @param object $level
     * @param int $promotionId
     * @return array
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

        // Lấy gifts (thêm điều kiện promotion_id và type = 'product')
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
     * Lấy chi tiết khuyến mãi hóa đơn
     *
     * @param object $promotion
     * @return array
     */
    private function getTotalPromotionDetails($promotion)
    {
        // Lấy levels
        $levels = DB::table('scodeweb_promotion_total_levels')
            ->where('promotion_id', $promotion->promotion_id)
            ->orderBy('min_total', 'asc')
            ->get();

        $formattedLevels = [];
        foreach ($levels as $level) {
            $formattedLevels[] = $this->formatTotalLevel($level, $promotion->promotion_id);
        }

        // Lấy items (products áp dụng)
        $products = DB::table('scodeweb_promotion_total_products')
            ->where('promotion_id', $promotion->promotion_id)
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
     * Format level của khuyến mãi hóa đơn
     *
     * @param object $level
     * @param int $promotionId
     * @return array
     */
    private function formatTotalLevel($level, $promotionId)
    {
        // Format condition
        $condition = [
            'min_total' => (float)$level->min_total ?? 0,
            'max_total' => (float)$level->max_total
        ];

        // Lấy gifts (thêm điều kiện promotion_id và type = 'total')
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
