<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Build base queries for both tables
        // Query 1: Get all orders from erp_orders
        $erpQuery = DB::table('erp_orders as eo')
            ->select(
                'eo.id',
                DB::raw("'erp' as source"),
                'eo.warehouse_name',
                'eo.date',
                'eo.reference_no',
                'eo.sales_name',
                'eo.dieu_phoi_name',
                'eo.customer_name',
                'eo.sale_status',
                'eo.grand_total',
                'eo.payment_status',
                'eo.created_at',
                'eo.updated_at'
            )
            ->whereNotNull('eo.app_code');

        // Query 2: Get orders from customer_orders
        // Exclude orders where erp_reference_no already exists in erp_orders.reference_no
        $customerQuery = DB::table('customer_orders as co')
            ->leftJoin('customers as c', 'co.customer_id', '=', 'c.id')
            ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
            ->leftJoin(
                DB::raw('(SELECT customer_order_id, SUM(quantity * unit_price) as total_amount FROM customer_order_items GROUP BY customer_order_id) as items'),
                'co.id',
                '=',
                'items.customer_order_id'
            )
            ->select(
                'co.id',
                DB::raw("'customer' as source"),
                'w.name as warehouse_name',
                'co.created_at as date',
                DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no"),
                DB::raw("NULL as sales_name"),
                DB::raw("NULL as dieu_phoi_name"),
                'c.name as customer_name',
                DB::raw("CASE
                    WHEN co.sync_status = 'pending' THEN 'pending'
                    WHEN co.sync_status = 'completed' THEN 'processing'
                    ELSE co.sync_status
                END as sale_status"),
                DB::raw("COALESCE(items.total_amount, 0) as grand_total"),
                DB::raw("'unpaid' as payment_status"),
                'co.created_at',
                'co.updated_at'
            )
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('erp_orders as eo')
                    ->whereColumn('eo.app_code', '=', 'co.erp_reference_no')
                    ->whereNotNull('co.erp_reference_no');
            })->whereIn('co.sync_status', ['completed', 'pending']);

        // Apply filters to ERP query
        // Flags to determine if we should exclude customer or ERP orders from union
        $excludeCustomerOrders = false;
        $excludeErpOrders = false;

        if ($request->filled('search_code')) {
            $erpQuery->where('eo.reference_no', 'like', '%' . $request->search_code . '%');
            $customerQuery->where(function ($q) use ($request) {
                $q->where('co.erp_reference_no', 'like', '%' . $request->search_code . '%')
                    ->orWhereRaw("CONCAT('TEMP-', co.id) LIKE ?", ['%' . $request->search_code . '%']);
            });
        }

        if ($request->filled('search_employee')) {
            $erpQuery->where('eo.sales_name', 'like', '%' . $request->search_employee . '%');
            // Exclude customer orders when searching by employee (they don't have sales_name)
            $excludeCustomerOrders = true;
        }

        if ($request->filled('search_coordinator')) {
            $erpQuery->where('eo.dieu_phoi_name', 'like', '%' . $request->search_coordinator . '%');
            // Exclude customer orders when searching by coordinator (they don't have dieu_phoi_name)
            $excludeCustomerOrders = true;
        }

        if ($request->filled('search_customer')) {
            $erpQuery->where('eo.customer_name', 'like', '%' . $request->search_customer . '%');
            $customerQuery->where('c.name', 'like', '%' . $request->search_customer . '%');
        }

        if ($request->filled('filter_status')) {
            $filterStatus = $request->filter_status;
            if (str_starts_with($filterStatus, 'cus_')) {
                $rawStatus = substr($filterStatus, 4);
                $customerQuery->where('co.sync_status', $rawStatus);
                $excludeErpOrders = true;
            } elseif (str_starts_with($filterStatus, 'erp_')) {
                $rawStatus = substr($filterStatus, 4);
                $erpQuery->where('eo.sale_status', $rawStatus);
                $excludeCustomerOrders = true;
            } else {
                $erpQuery->where('eo.sale_status', $filterStatus);
                $customerQuery->where('co.sync_status', $filterStatus);
            }
        }

        if ($request->filled('filter_warehouse')) {
            $erpQuery->where('eo.warehouse_id', $request->filter_warehouse);
            $customerQuery->where('co.warehouse_id', $request->filter_warehouse);
        }

        if ($request->filled('date_from')) {
            $erpQuery->whereDate('eo.date', '>=', $request->date_from);
            $customerQuery->whereDate('co.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $erpQuery->whereDate('eo.date', '<=', $request->date_to);
            $customerQuery->whereDate('co.created_at', '<=', $request->date_to);
        }

        // Combine both queries using UNION ALL
        if ($excludeErpOrders && !$excludeCustomerOrders) {
            $unionQuery = $customerQuery;
        } elseif ($excludeCustomerOrders) {
            $unionQuery = $erpQuery;
        } else {
            $unionQuery = $erpQuery->unionAll($customerQuery);
        }

        // Wrap the union in a subquery for sorting and pagination
        $query = DB::table(DB::raw("({$unionQuery->toSql()}) as orders"))
            ->mergeBindings($unionQuery);

        // Sorting
        $sortBy = $request->get('sort_by', 'date');
        $sortOrder = $request->get('sort_order', 'desc');

        $sortColumn = match ($sortBy) {
            'date' => 'date',
            'total' => 'grand_total',
            'reference_no' => 'reference_no',
            default => 'date'
        };

        $query->orderBy($sortColumn, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $orders = $query->paginate($perPage)->appends($request->all());

        // Get warehouses for filter
        $warehouses = DB::table('warehouse')
            ->select('id', 'name', 'code')
            ->orderBy('name')
            ->get();


        // Check if this is an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.orders.partials.order_table_rows', compact('orders'))->render(),
                'pagination_data' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                    'per_page' => $orders->perPage()
                ]
            ]);
        }



        return view('admin.orders.index', compact('orders', 'warehouses'));
    }

    public function detail(Request $request, $id, $source = null)
    {
        // Nếu không có source, tự động xác định từ đơn hàng
        if (!$source) {
            // Kiểm tra xem đơn hàng có trong erp_orders không
            $erpOrder = DB::table('erp_orders')->where('id', $id)->whereNotNull('app_code')->exists();
            $source = $erpOrder ? 'erp' : 'customer';
        }

        // Lấy thông tin đơn hàng dựa trên source
        if ($source === 'erp') {
            $order = DB::table('erp_orders')
                ->where('id', $id)
                ->whereNotNull('app_code')
                ->first();
        } else {
            // Lấy từ customer_orders
            $order = DB::table('customer_orders as co')
                ->leftJoin('customers as c', 'co.customer_id', '=', 'c.id')
                ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
                ->select(
                    'co.id',
                    'co.customer_id',
                    'co.warehouse_id',
                    'co.created_at as date',
                    DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no"),
                    DB::raw("NULL as sales_name"),
                    DB::raw("NULL as dieu_phoi_name"),
                    'c.name as customer_name',
                    DB::raw("CASE
                        WHEN co.sync_status = 'pending' THEN 'pending'
                        WHEN co.sync_status = 'completed' THEN 'processing'
                        ELSE co.sync_status
                    END as sale_status"),
                    DB::raw("'unpaid' as payment_status"),
                    DB::raw("0 as paid")
                )
                ->where('co.id', $id)
                ->first();

            // Tính tổng tiền từ customer_order_items
            if ($order) {
                $totalAmount = DB::table('customer_order_items')
                    ->where('customer_order_id', $id)
                    ->sum(DB::raw('quantity * unit_price'));
                $order->grand_total = $totalAmount;
            }
        }

        if (!$order) {
            return redirect()->route('admin.order.index')
                ->with('error', 'Không tìm thấy đơn hàng');
        }

        // Lấy thông tin công ty
        $companyInfo = DB::table('customers')
            ->select(
                'id',
                'name',
                'company',
                'vat_no',
                'phone',
                'email',
                DB::raw("IF(address_new IS NOT NULL AND address_new != '', address_new, address) as full_address")
            )
            ->where('group_name', 'biller')
            ->first();

        // Lấy thông tin chi nhánh (warehouse)
        $warehouseInfo = DB::table('warehouse')
            ->where('id', $order->warehouse_id)
            ->first();

        // Lấy thông tin khách hàng
        $customerInfo = DB::table('customers')
            ->select(
                'id',
                'name',
                'company',
                'vat_no',
                'phone',
                'email',
                DB::raw("IF(address_new IS NOT NULL AND address_new != '', address_new, address) as full_address")
            )
            ->where('id', $order->customer_id)
            ->first();

        // Lấy danh sách sản phẩm trong đơn hàng dựa trên source
        if ($source === 'erp') {
            // Lấy tất cả items
            $allItems = DB::table('erp_order_items')
                ->where('erp_order_id', $id)
                ->get();

            // Phân loại sản phẩm: gift_id = 0 là sản phẩm mua, gift_id != 0 là quà tặng
            $orderItems = $allItems->where('gift_id', 0)->values();
            $giftItems = $allItems->where('gift_id', '!=', 0)->values();

            // Lấy thông tin khuyến mãi của đơn hàng (nếu có)
            $allPromotions = DB::table('erp_order_promotions')
                ->where('erp_order_id', $id)
                ->get();

            // Phân loại promotions theo type
            // 1. Product promotions (promotion_type = 'product') - gắn với từng sản phẩm
            $productPromotions = $allPromotions->where('promotion_type', 'product');
            // 2. Batch date promotions (promotion_type = 'batch_date') - khuyến mãi theo lô date
            $batchDatePromotions = $allPromotions->where('promotion_type', 'batch_date');
            // 3. Order/Total promotions (promotion_type = 'total') - áp dụng cho cả hóa đơn
            $orderPromotions = $allPromotions->where('promotion_type', 'total');

            // Lấy quà tặng khuyến mãi từ bảng erp_promotion_gifts (nếu có)
            $promotionGifts = collect();
            if ($allPromotions->isNotEmpty()) {
                $promotionIds = $allPromotions->pluck('id')->toArray();
                $promotionGifts = DB::table('erp_promotion_gifts')
                    ->whereIn('erp_order_promotion_id', $promotionIds)
                    ->get()
                    ->groupBy('erp_order_promotion_id');
            }

            // Gắn khuyến mãi theo sản phẩm vào từng item
            $orderItems = $orderItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
                // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
                $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                })->map(function ($promotion) use ($promotionGifts) {
                    // Lấy quà tặng của khuyến mãi này
                    $gifts = $promotionGifts->get($promotion->id, collect());
                    $promotion->gifts = $gifts;
                    return $promotion;
                })->values();

                // Tìm các khuyến mãi theo lô date áp dụng cho item này
                $itemBatchDatePromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                })->map(function ($promotion) use ($promotionGifts) {
                    // Lấy quà tặng của khuyến mãi này
                    $gifts = $promotionGifts->get($promotion->id, collect());
                    $promotion->gifts = $gifts;
                    return $promotion;
                })->values();

                $item->item_promotions = $itemPromotions;
                $item->batch_date_promotions = $itemBatchDatePromotions;
                return $item;
            });

            // Gắn quà tặng vào khuyến mãi hóa đơn
            $orderPromotions = $orderPromotions->map(function ($promotion) use ($promotionGifts) {
                $gifts = $promotionGifts->get($promotion->id, collect());
                $promotion->gifts = $gifts;
                return $promotion;
            })->values();

            // Format sản phẩm quà tặng - Gộp theo product_id
            $groupedGiftItems = $giftItems->groupBy('product_id')->map(function ($items) {
                $firstItem = $items->first();
                $totalQuantity = $items->sum('quantity');
                return (object) [
                    'product_id' => $firstItem->product_id,
                    'product_code' => $firstItem->product_code,
                    'product_name' => $firstItem->product_name,
                    'product_unit_code' => $firstItem->product_unit_code ?? null,
                    'quantity' => (float) $totalQuantity,
                    'is_gift' => true,
                    'product_image' => $firstItem->product_image ?? null,
                ];
            })->values();
        } else {
            // Lấy từ customer_order_items
            $orderItems = DB::table('customer_order_items as coi')
                ->select(
                    'coi.*',
                    DB::raw("0 as promotion_id"),
                    DB::raw("0 as gift_id"),
                    DB::raw("0 as tax"),
                    DB::raw("0 as item_tax"),
                    DB::raw("0 as item_discount"),
                    DB::raw("0 as discount"),
                    DB::raw("(coi.quantity * coi.unit_price) as subtotal")
                )
                ->where('coi.customer_order_id', $id)
                ->get();

            // Customer orders không có khuyến mãi
            $productPromotions = collect();
            $batchDatePromotions = collect();
            $orderPromotions = collect();
            $promotionGifts = collect();
            $giftItems = collect();
            $groupedGiftItems = collect();
        }

        // Tính toán các giá trị tổng
        $subtotal = $orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $totalTax = $orderItems->sum('item_tax');
        $totalDiscount = $orderItems->sum('item_discount');

        // Tính tổng chiết khấu từ khuyến mãi sản phẩm
        $totalProductPromotionDiscount = $source === 'erp' ? $productPromotions->sum('discount_total') : 0;
        // Tính tổng chiết khấu từ khuyến mãi lô date
        $totalBatchDatePromotionDiscount = $source === 'erp' ? $batchDatePromotions->sum('discount_total') : 0;
        // Tính tổng chiết khấu từ khuyến mãi hóa đơn
        $totalOrderPromotionDiscount = $orderPromotions->sum('discount_total');
        // Tổng chiết khấu từ tất cả khuyến mãi
        $totalPromotionDiscount = $totalProductPromotionDiscount + $totalBatchDatePromotionDiscount + $totalOrderPromotionDiscount;


        // Tính tổng dư nợ trên tất cả đơn hàng
        $result = DB::table('erp_orders')
            ->selectRaw('SUM(grand_total) as total_grand, SUM(paid) as total_paid')
            ->whereNotNull('app_code')
            ->first();

        $totalDebt = ($result->total_grand ?? 0) - ($result->total_paid ?? 0);


        // dd($orderItems);

        return view('admin.orders.detail', compact(
            'order',
            'source',
            'companyInfo',
            'warehouseInfo',
            'customerInfo',
            'orderItems',
            'productPromotions',
            'batchDatePromotions',
            'orderPromotions',
            'promotionGifts',
            'giftItems',
            'groupedGiftItems',
            'subtotal',
            'totalTax',
            'totalDiscount',
            'totalProductPromotionDiscount',
            'totalBatchDatePromotionDiscount',
            'totalOrderPromotionDiscount',
            'totalPromotionDiscount',
            'totalDebt'
        ));
    }

    public function export(Request $request)
    {
        // Get selected order IDs
        $ids = $request->get('ids');

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất 1 đơn hàng để xuất');
        }

        // Convert comma-separated string to array
        $idsArray = explode(',', $ids);

        // Build the same query structure as index method
        $erpQuery = DB::table('erp_orders as eo')
            ->leftJoin('customers as ec', 'eo.customer_id', '=', 'ec.id')
            ->select(
                'eo.id',
                DB::raw("'erp' as source"),
                'eo.warehouse_name',
                'eo.date',
                'eo.reference_no',
                'eo.sales_name',
                'eo.dieu_phoi_name',
                'eo.customer_name',
                'eo.sale_status',
                'eo.grand_total',
                'eo.payment_status',
                'ec.address as customer_address_old',
                'ec.address_new as customer_address_new',
                'eo.created_at',
                'eo.updated_at'
            )
            ->whereIn('eo.id', $idsArray);

        // Query customer_orders but exclude orders that already exist in erp_orders
        // to avoid duplicate data
        $customerQuery = DB::table('customer_orders as co')
            ->leftJoin('customers as c', 'co.customer_id', '=', 'c.id')
            ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
            ->leftJoin(
                DB::raw('(SELECT customer_order_id, SUM(quantity * unit_price) as total_amount FROM customer_order_items GROUP BY customer_order_id) as items'),
                'co.id',
                '=',
                'items.customer_order_id'
            )
            ->select(
                'co.id',
                DB::raw("'customer' as source"),
                'w.name as warehouse_name',
                'co.created_at as date',
                DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no"),
                DB::raw("NULL as sales_name"),
                DB::raw("NULL as dieu_phoi_name"),
                'c.name as customer_name',
                DB::raw("CASE
                    WHEN co.sync_status = 'pending' THEN 'pending'
                    WHEN co.sync_status = 'completed' THEN 'processing'
                    ELSE co.sync_status
                END as sale_status"),
                DB::raw("COALESCE(items.total_amount, 0) as grand_total"),
                DB::raw("'unpaid' as payment_status"),
                'c.address as customer_address_old',
                'c.address_new as customer_address_new',
                'co.created_at',
                'co.updated_at'
            )
            ->whereIn('co.id', $idsArray)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('erp_orders as eo')
                    ->whereColumn('eo.app_code', '=', 'co.erp_reference_no')
                    ->whereNotNull('co.erp_reference_no');
            });

        // Combine queries
        $unionQuery = $erpQuery->unionAll($customerQuery);

        // Get orders
        $orders = DB::table(DB::raw("({$unionQuery->toSql()}) as orders"))
            ->mergeBindings($unionQuery)
            ->orderBy('date', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'Không tìm thấy đơn hàng nào');
        }

        // Generate filename
        $filename = 'don-hang-' . date('Y-m-d-His') . '.xlsx';

        // Export to Excel
        return Excel::download(new OrdersExport($orders), $filename);
    }
}
