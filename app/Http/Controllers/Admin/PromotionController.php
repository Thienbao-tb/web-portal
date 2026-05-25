<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class PromotionController extends Controller
{
    /**
     * Hiển thị danh sách khuyến mãi
     */
    public function index(Request $request)
    {
        try {
            $query = DB::table('scodeweb_promotions as sp')
                ->leftJoin('warehouse as w', 'sp.warehouse_id', '=', 'w.id')
                ->select([
                    'sp.id',
                    'sp.promotion_id',
                    'sp.name',
                    'sp.promotion_code',
                    'sp.start_date',
                    'sp.end_date',
                    'sp.status',
                    'sp.promotion_type',
                    'sp.created_by',
                    'sp.created',
                    'sp.warehouse_id',
                    'sp.note',
                    'sp.mode',
                    'sp.is_stackable',
                    'sp.show_in_internal_app',
                    'sp.show_in_customer_app',
                    'sp.show_in_customer_web',
                    'sp.customer_group',
                    'sp.customer_ids',
                    'w.name as warehouse_name'
                ])
                ->where('sp.deleted', 0)
                ->orderBy('sp.created', 'desc');

            // Tìm kiếm
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('sp.name', 'like', "%{$search}%")
                        ->orWhere('sp.promotion_code', 'like', "%{$search}%");
                });
            }

            // Lọc theo loại
            if ($request->has('type') && !empty($request->type)) {
                $query->where('sp.promotion_type', $request->type);
            }

            // Lọc theo trạng thái
            if ($request->filled('status')) {
                $query->where('sp.status', (int) $request->status);
            }

            // Lọc theo khoảng thời gian
            // start_date: Lọc các CTKM bắt đầu từ ngày này trở về sau
            // end_date: Lọc các CTKM kết thúc đến ngày này trở về trước
            if ($request->filled('start_date')) {
                $query->whereDate('sp.start_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('sp.end_date', '<=', $request->end_date);
            }

            $promotions = $query->paginate(10);

            // Format dữ liệu
            foreach ($promotions as $promotion) {
                $promotion->is_active = ($promotion->status == 1);
                $promotion->products_count = $this->getProductsCount($promotion->id, $promotion->promotion_type);
                $promotion->levels_count = $this->getLevelsCount($promotion->id, $promotion->promotion_type);

                // Format customer scope
                $promotion->customer_scope_display = $this->formatCustomerScope(
                    $promotion->customer_group,
                    $promotion->customer_ids
                );
            }

            return view('admin.promotion.index', compact('promotions'));
        } catch (Exception $e) {
            Log::error('Error loading promotions: ' . $e->getMessage());
            return view('admin.promotion.index')->with('error', 'Có lỗi khi tải dữ liệu');
        }
    }

    /**
     * Lấy chi tiết khuyến mãi
     * Sử dụng id (auto increment) làm khóa chính
     */
    public function show($id)
    {
        try {
            // Tìm theo id (auto increment) với JOIN warehouse
            $promotion = DB::table('scodeweb_promotions as sp')
                ->leftJoin('warehouse as w', 'sp.warehouse_id', '=', 'w.id')
                ->select('sp.*', 'w.name as warehouse_name')
                ->where('sp.id', $id)
                ->where('sp.deleted', 0)
                ->first();

            if (!$promotion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khuyến mãi'
                ], 404);
            }

            // Format customer scope
            $promotion->customer_scope_display = $this->formatCustomerScope(
                $promotion->customer_group,
                $promotion->customer_ids
            );

            // Lấy chi tiết theo loại khuyến mãi
            if ($promotion->promotion_type === 'product') {
                $promotion->products = $this->getPromotionProducts($promotion->id);
                $promotion->levels = $this->getPromotionLevels($promotion->id);
            } else if ($promotion->promotion_type === 'total') {
                $promotion->products = $this->getPromotionTotalProducts($promotion->id);
                $promotion->levels = $this->getPromotionTotalLevels($promotion->id);
            }

            return response()->json([
                'success' => true,
                'data' => $promotion
            ]);
        } catch (Exception $e) {
            Log::error('Error getting promotion detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi khi tải chi tiết'
            ], 500);
        }
    }

    /**
     * Cập nhật trạng thái hiển thị
     * Sử dụng id (auto increment)
     */
    public function updateDisplayStatus(Request $request, $id)
    {
        try {
            $field = $request->input('field');
            $value = (int) $request->input('value');

            Log::info('Update display status', [
                'id' => $id,
                'field' => $field,
                'value' => $value,
                'type' => gettype($value)
            ]);

            // Map field từ frontend → tên cột thật trong DB
            $fieldMap = [
                'app_internal'  => 'show_in_internal_app',
                'app_customer'  => 'show_in_customer_app',
                'web_customer'  => 'show_in_customer_web',
            ];

            // Kiểm tra field có hợp lệ không
            if (!array_key_exists($field, $fieldMap)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trường không hợp lệ'
                ], 400);
            }

            $dbField = $fieldMap[$field];

            // Update theo id (auto increment)
            $updated = DB::table('scodeweb_promotions')
                ->where('id', $id)
                ->where('deleted', 0)
                ->update([$dbField => $value]);

            if ($updated === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khuyến mãi hoặc không có thay đổi'
                ], 404);
            }

            Log::info('Update result', [
                'updated_rows' => $updated,
                'db_field' => $dbField,
                'value' => $value
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành công',
                'data' => [
                    'field' => $dbField,
                    'value' => $value
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating display status: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi khi cập nhật'
            ], 500);
        }
    }

    // ==================== PRIVATE METHODS ====================

    /**
     * Format customer scope display
     */
    private function formatCustomerScope($customerGroupJson, $customerIdsJson)
    {
        // Decode JSON - vì cột là TEXT nên cần decode thủ công
        $customerGroup = is_string($customerGroupJson) ? json_decode($customerGroupJson, true) : $customerGroupJson;
        $customerIds = is_string($customerIdsJson) ? json_decode($customerIdsJson, true) : $customerIdsJson;

        // Đảm bảo là array
        $customerGroup = is_array($customerGroup) ? $customerGroup : [];
        $customerIds = is_array($customerIds) ? $customerIds : [];

        // Trường hợp 1: Tất cả khách hàng
        if (in_array('all', $customerGroup)) {
            return [
                'type' => 'all',
                'display' => 'Tất cả khách hàng',
                'full_display' => 'Tất cả khách hàng',
                'count' => 0
            ];
        }

        // Trường hợp 2: Nhóm khách hàng
        if (!empty($customerGroup) && !in_array('all', $customerGroup)) {
            // Lọc bỏ các giá trị không hợp lệ và convert sang integer
            $validGroupIds = array_filter(array_map(function ($id) {
                return is_numeric($id) ? (int)$id : null;
            }, $customerGroup));

            Log::info('Valid Group IDs', ['validGroupIds' => $validGroupIds]);

            if (!empty($validGroupIds)) {
                $groupNames = DB::table('customer_groups')
                    ->whereIn('id', $validGroupIds)
                    ->pluck('name')
                    ->toArray();

                Log::info('Customer Groups Query Result', [
                    'validGroupIds' => $validGroupIds,
                    'groupNames' => $groupNames,
                    'count' => count($groupNames)
                ]);

                $count = count($groupNames);

                if ($count > 0) {
                    $fullDisplay = implode(', ', $groupNames);

                    // Hiển thị rút gọn nếu có nhiều nhóm
                    if ($count > 2) {
                        $display = implode(', ', array_slice($groupNames, 0, 2)) . '... (+' . ($count - 2) . ')';
                    } else {
                        $display = $fullDisplay;
                    }

                    return [
                        'type' => 'group',
                        'display' => $display,
                        'full_display' => $fullDisplay,
                        'count' => $count
                    ];
                } else {
                    // Không tìm thấy tên nhóm, hiển thị ID
                    return [
                        'type' => 'group',
                        'display' => 'Nhóm: ' . implode(', ', $validGroupIds),
                        'full_display' => 'Nhóm ID: ' . implode(', ', $validGroupIds),
                        'count' => count($validGroupIds)
                    ];
                }
            }
        }

        // Trường hợp 3: Khách hàng riêng lẻ
        if (!empty($customerIds)) {
            $count = count($customerIds);
            $fullDisplay = 'Khách hàng riêng lẻ: ' . implode(', ', $customerIds);

            // Hiển thị rút gọn nếu có nhiều ID
            if ($count > 3) {
                $display = 'KH riêng lẻ: ' . implode(', ', array_slice($customerIds, 0, 3)) . '... (+' . ($count - 3) . ')';
            } else {
                $display = 'KH riêng lẻ: ' . implode(', ', $customerIds);
            }

            return [
                'type' => 'specific',
                'display' => $display,
                'full_display' => $fullDisplay,
                'ids' => $customerIds,
                'count' => $count
            ];
        }

        return [
            'type' => 'none',
            'display' => 'Chưa xác định',
            'full_display' => 'Chưa xác định',
            'count' => 0
        ];
    }

    /**
     * Đếm số sản phẩm
     * Sử dụng promotion_id để join với bảng con
     */
    private function getProductsCount($id, $type)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return 0;
        }

        if ($type === 'product') {
            return DB::table('scodeweb_promotion_products')
                ->where('promotion_id', $promotion->promotion_id)
                ->count();
        } else {
            return DB::table('scodeweb_promotion_total_products')
                ->where('promotion_id', $promotion->promotion_id)
                ->count();
        }
    }

    /**
     * Đếm số cấp độ
     * Sử dụng promotion_id để join với bảng con
     */
    private function getLevelsCount($id, $type)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return 0;
        }

        if ($type === 'product') {
            return DB::table('scodeweb_promotion_levels')
                ->where('promotion_id', $promotion->promotion_id)
                ->count();
        } else {
            return DB::table('scodeweb_promotion_total_levels')
                ->where('promotion_id', $promotion->promotion_id)
                ->count();
        }
    }

    /**
     * Lấy sản phẩm khuyến mãi loại product
     * Sử dụng promotion_id để join với bảng con
     */
    private function getPromotionProducts($id)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return [];
        }

        return DB::table('scodeweb_promotion_products')
            ->where('promotion_id', $promotion->promotion_id)
            ->get();
    }

    /**
     * Lấy cấp độ khuyến mãi loại product
     * Sử dụng promotion_id để join với bảng con
     */
    private function getPromotionLevels($id)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return [];
        }

        $levels = DB::table('scodeweb_promotion_levels')
            ->where('promotion_id', $promotion->promotion_id)
            ->get();

        foreach ($levels as $level) {
            $level->gifts = DB::table('scodeweb_promotion_gifts')
                ->where('level_id', $level->level_id)
                ->get();
        }

        return $levels;
    }

    /**
     * Lấy sản phẩm khuyến mãi loại total
     * Sử dụng promotion_id để join với bảng con
     */
    private function getPromotionTotalProducts($id)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return [];
        }

        return DB::table('scodeweb_promotion_total_products')
            ->where('promotion_id', $promotion->promotion_id)
            ->get();
    }

    /**
     * Lấy cấp độ khuyến mãi loại total
     * Sử dụng promotion_id để join với bảng con
     */
    private function getPromotionTotalLevels($id)
    {
        // Lấy promotion_id từ id
        $promotion = DB::table('scodeweb_promotions')
            ->select('promotion_id')
            ->where('id', $id)
            ->first();

        if (!$promotion || !$promotion->promotion_id) {
            return [];
        }

        $levels = DB::table('scodeweb_promotion_total_levels')
            ->where('promotion_id', $promotion->promotion_id)
            ->get();

        foreach ($levels as $level) {
            $level->gifts = DB::table('scodeweb_promotion_gifts')
                ->where('level_id', $level->total_level_id)
                ->get();
        }

        return $levels;
    }
}
