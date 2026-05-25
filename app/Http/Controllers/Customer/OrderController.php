<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class OrderController extends Controller
{
    // public function index(Request $request)
    // {
    //     try {
    //         // Lấy thông tin customer hiện tại
    //         $user = Auth::user();
    //         $customerId = $user->id_customer ?? null;


    //         if (!$customerId) {
    //             return view('customer.orders.index', [
    //                 'orders' => collect(),
    //                 'warehouses' => collect(),
    //                 'message' => 'Không tìm thấy thông tin khách hàng'
    //             ]);
    //         }

    //         // Lấy danh sách app_code đã tồn tại trong erp_orders của customer này
    //         $existingAppCodes = DB::table('erp_orders')
    //             ->where('customer_id', $customerId)
    //             ->whereNotNull('app_code')
    //             ->pluck('app_code')
    //             ->toArray();

    //         // Lấy customer orders:
    //         // - sync_status là 'pending' hoặc 'completed'
    //         // - VÀ erp_reference_no chưa tồn tại trong erp_orders.app_code (chưa sync hoặc chưa có bản ERP tương ứng)
    //         $customerOrders = DB::table('customer_orders as co')
    //             ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
    //             ->where('co.customer_id', $customerId)
    //             ->whereIn('co.sync_status', ['pending', 'completed'])
    //             ->where(function ($query) use ($existingAppCodes) {
    //                 $query->whereNull('co.erp_reference_no')
    //                     ->orWhere(function ($subQuery) use ($existingAppCodes) {
    //                         if (!empty($existingAppCodes)) {
    //                             $subQuery->whereNotIn('co.erp_reference_no', $existingAppCodes);
    //                         }
    //                     });
    //             })
    //             ->select(
    //                 'co.id',
    //                 DB::raw("'customer' as order_type"),
    //                 'co.customer_id',
    //                 'co.warehouse_id',
    //                 'w.name as warehouse_name',
    //                 'w.code as warehouse_code',
    //                 'co.sync_status',
    //                 'co.erp_reference_no',
    //                 'co.scheduled_sync_at',
    //                 'co.synced_at',
    //                 'co.created_at as order_date',
    //                 'co.created_at',
    //                 'co.updated_at',
    //                 DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no")
    //             )
    //             ->get();

    //         // Lấy ERP orders (tất cả)
    //         $erpOrders = DB::table('erp_orders as eo')
    //             ->leftJoin('warehouse as w', 'eo.warehouse_id', '=', 'w.id')
    //             ->where('eo.customer_id', $customerId)
    //             ->select(
    //                 'eo.id',
    //                 DB::raw("'erp' as order_type"),
    //                 'eo.customer_id',
    //                 'eo.warehouse_id',
    //                 'w.name as warehouse_name',
    //                 'w.code as warehouse_code',
    //                 'eo.reference_no',
    //                 'eo.date as order_date',
    //                 'eo.customer_name',
    //                 'eo.sales_name',
    //                 'eo.dieu_phoi_name',
    //                 'eo.sale_status',
    //                 'eo.delivery_status_text',
    //                 'eo.payment_status',
    //                 'eo.grand_total',
    //                 'eo.paid',
    //                 'eo.total_items',
    //                 'eo.synced_at',
    //                 'eo.created_at',
    //                 'eo.updated_at'
    //             )
    //             ->get();

    //         // Gộp và sắp xếp theo thời gian
    //         $allOrders = $customerOrders->concat($erpOrders)
    //             ->sortByDesc('order_date')
    //             ->values();

    //         // Apply filters
    //         if ($request->filled('search_code')) {
    //             $allOrders = $allOrders->filter(function ($order) use ($request) {
    //                 return stripos($order->reference_no, $request->search_code) !== false;
    //             });
    //         }

    //         if ($request->filled('filter_status')) {
    //             $filterStatus = $request->filter_status;

    //             $allOrders = $allOrders->filter(function ($order) use ($filterStatus) {
    //                 switch ($filterStatus) {
    //                     case 'temp': // Đơn tạm
    //                         return $order->order_type === 'customer' && $order->sync_status === 'pending';

    //                     case 'new': // Đơn mới
    //                         return $order->order_type === 'customer' && $order->sync_status === 'completed';

    //                     case 'processing': // Đang xử lý (ERP pending)
    //                         return $order->order_type === 'erp' && $order->sale_status === 'pending';

    //                     case 'delivering': // Đang giao
    //                         return $order->order_type === 'erp' && $order->sale_status === 'delivering';

    //                     case 'completed': // Thành công (ERP completed)
    //                         return $order->order_type === 'erp' && $order->sale_status === 'completed';

    //                     case 'failed': // Thất bại
    //                         return $order->order_type === 'erp' && $order->sale_status === 'delivery_failed';

    //                     default:
    //                         return false;
    //                 }
    //             });
    //         }

    //         if ($request->filled('filter_warehouse')) {
    //             $allOrders = $allOrders->filter(function ($order) use ($request) {
    //                 return $order->warehouse_id == $request->filter_warehouse;
    //             });
    //         }

    //         if ($request->filled('date_from')) {
    //             $dateFrom = $request->date_from;
    //             $allOrders = $allOrders->filter(function ($order) use ($dateFrom) {
    //                 return date('Y-m-d', strtotime($order->order_date)) >= $dateFrom;
    //             });
    //         }

    //         if ($request->filled('date_to')) {
    //             $dateTo = $request->date_to;
    //             $allOrders = $allOrders->filter(function ($order) use ($dateTo) {
    //                 return date('Y-m-d', strtotime($order->order_date)) <= $dateTo;
    //             });
    //         }

    //         // Phân trang thủ công
    //         $perPage = $request->get('per_page', 15);
    //         $currentPage = $request->input('page', 1);
    //         $offset = ($currentPage - 1) * $perPage;

    //         $total = $allOrders->count();
    //         $paginatedOrders = $allOrders->slice($offset, $perPage)->values();

    //         // Load items cho customer orders
    //         $customerOrderIds = $paginatedOrders
    //             ->where('order_type', 'customer')
    //             ->pluck('id')
    //             ->toArray();

    //         if (!empty($customerOrderIds)) {
    //             $customerItems = DB::table('customer_order_items')
    //                 ->whereIn('customer_order_id', $customerOrderIds)
    //                 ->get()
    //                 ->groupBy('customer_order_id');

    //             foreach ($paginatedOrders as $order) {
    //                 if ($order->order_type === 'customer') {
    //                     $items = $customerItems->get($order->id, collect());
    //                     $order->items = $items->values();

    //                     $order->grand_total = $items->sum(function ($item) {
    //                         return $item->quantity * $item->unit_price;
    //                     });

    //                     $order->total_items = $items->count();
    //                     $order->can_edit = $this->canEditOrder($order);
    //                 }
    //             }
    //         }

    //         // Load items cho ERP orders
    //         $erpOrderIds = $paginatedOrders
    //             ->where('order_type', 'erp')
    //             ->pluck('id')
    //             ->toArray();

    //         if (!empty($erpOrderIds)) {
    //             $erpItems = DB::table('erp_order_items')
    //                 ->whereIn('erp_order_id', $erpOrderIds)
    //                 ->where('gift_id', 0)
    //                 ->get()
    //                 ->groupBy('erp_order_id');

    //             foreach ($paginatedOrders as $order) {
    //                 if ($order->order_type === 'erp') {
    //                     $items = $erpItems->get($order->id, collect())->values();
    //                     $order->items = $items;
    //                     $order->total_items = $items->count();
    //                     $order->can_edit = false;
    //                 }
    //             }
    //         }

    //         // Get warehouses for filter
    //         $warehouses = DB::table('warehouse')
    //             ->select('id', 'name', 'code')
    //             ->orderBy('name')
    //             ->get();

    //         // Tạo pagination object thủ công
    //         $pagination = new \Illuminate\Pagination\LengthAwarePaginator(
    //             $paginatedOrders,
    //             $total,
    //             $perPage,
    //             $currentPage,
    //             [
    //                 'path' => $request->url(),
    //                 'query' => $request->query(),
    //             ]
    //         );

    //         // Check if this is an AJAX request
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => true,
    //                 'html' => view('customer.orders.partials.order_table_rows', ['orders' => $pagination])->render(),
    //                 'pagination_data' => [
    //                     'current_page' => $pagination->currentPage(),
    //                     'last_page' => $pagination->lastPage(),
    //                     'total' => $pagination->total(),
    //                     'per_page' => $pagination->perPage()
    //                 ]
    //             ]);
    //         }

    //         return view('customer.orders.index', compact('pagination', 'warehouses'));
    //     } catch (\Exception $e) {
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
    //             ], 500);
    //         }

    //         return view('customer.orders.index', [
    //             'pagination' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15),
    //             'warehouses' => collect(),
    //             'error' => 'Có lỗi xảy ra: ' . $e->getMessage()
    //         ]);
    //     }
    // }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $customerId = $user->id_customer ?? null;

            if (!$customerId) {
                return view('customer.orders.index', [
                    'orders' => collect(),
                    'warehouses' => collect(),
                    'message' => 'Không tìm thấy thông tin khách hàng'
                ]);
            }

            // Lấy danh sách app_code đã tồn tại trong erp_orders của customer này
            $existingAppCodes = DB::table('erp_orders')
                ->where('customer_id', $customerId)
                ->whereNotNull('app_code')
                ->pluck('app_code')
                ->toArray();

            // Lấy customer orders theo 2 nhóm:
            // Nhóm 1: sync_status = 'pending' AND erp_reference_no IS NULL
            // Nhóm 2: sync_status = 'completed' AND erp_reference_no IS NOT NULL
            //         AND erp_reference_no không trùng với bất kỳ app_code nào trong erp_orders
            $customerOrders = DB::table('customer_orders as co')
                ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
                ->where('co.customer_id', $customerId)
                ->where(function ($query) use ($existingAppCodes) {

                    // Nhóm 1: pending + erp_reference_no = null
                    $query->where(function ($q) {
                        $q->where('co.sync_status', 'pending')
                            ->whereNull('co.erp_reference_no');
                    });

                    // Nhóm 2: completed + erp_reference_no != null + chưa có trong erp_orders
                    $query->orWhere(function ($q) use ($existingAppCodes) {
                        $q->where('co.sync_status', 'completed')
                            ->whereNotNull('co.erp_reference_no');

                        if (!empty($existingAppCodes)) {
                            $q->whereNotIn('co.erp_reference_no', $existingAppCodes);
                        }
                    });
                })
                ->select(
                    'co.id',
                    DB::raw("'customer' as order_type"),
                    'co.customer_id',
                    'co.warehouse_id',
                    'w.name as warehouse_name',
                    'w.code as warehouse_code',
                    'co.sync_status',
                    'co.erp_reference_no',
                    'co.scheduled_sync_at',
                    'co.synced_at',
                    'co.created_at as order_date',
                    'co.created_at',
                    'co.updated_at',
                    DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no")
                )
                ->get();

            // Lấy tất cả ERP orders
            $erpOrders = DB::table('erp_orders as eo')
                ->leftJoin('warehouse as w', 'eo.warehouse_id', '=', 'w.id')
                ->where('eo.customer_id', $customerId)
                ->select(
                    'eo.id',
                    DB::raw("'erp' as order_type"),
                    'eo.customer_id',
                    'eo.warehouse_id',
                    'w.name as warehouse_name',
                    'w.code as warehouse_code',
                    'eo.reference_no',
                    'eo.date as order_date',
                    'eo.customer_name',
                    'eo.sales_name',
                    'eo.dieu_phoi_name',
                    'eo.sale_status',
                    'eo.delivery_status_text',
                    'eo.payment_status',
                    'eo.grand_total',
                    'eo.paid',
                    'eo.total_items',
                    'eo.synced_at',
                    'eo.created_at',
                    'eo.updated_at'
                )
                ->get();

            // Gộp và sắp xếp theo thời gian
            $allOrders = $customerOrders->concat($erpOrders)
                ->sortByDesc('order_date')
                ->values();

            // Apply filters
            if ($request->filled('search_code')) {
                $allOrders = $allOrders->filter(function ($order) use ($request) {
                    return stripos($order->reference_no, $request->search_code) !== false;
                });
            }

            if ($request->filled('filter_status')) {
                $filterStatus = $request->filter_status;

                $allOrders = $allOrders->filter(function ($order) use ($filterStatus) {
                    switch ($filterStatus) {
                        case 'temp': // Đơn tạm
                            return $order->order_type === 'customer' && $order->sync_status === 'pending';

                        case 'new': // Đơn mới
                            return $order->order_type === 'customer' && $order->sync_status === 'completed';

                        case 'processing': // Đang xử lý (ERP pending)
                            return $order->order_type === 'erp' && $order->sale_status === 'pending';

                        case 'delivering': // Đang giao
                            return $order->order_type === 'erp' && $order->sale_status === 'delivering';

                        case 'completed': // Thành công (ERP completed)
                            return $order->order_type === 'erp' && $order->sale_status === 'completed';

                        case 'failed': // Thất bại
                            return $order->order_type === 'erp' && $order->sale_status === 'delivery_failed';

                        default:
                            return false;
                    }
                });
            }

            if ($request->filled('filter_warehouse')) {
                $allOrders = $allOrders->filter(function ($order) use ($request) {
                    return $order->warehouse_id == $request->filter_warehouse;
                });
            }

            if ($request->filled('date_from')) {
                $dateFrom = $request->date_from;
                $allOrders = $allOrders->filter(function ($order) use ($dateFrom) {
                    return date('Y-m-d', strtotime($order->order_date)) >= $dateFrom;
                });
            }

            if ($request->filled('date_to')) {
                $dateTo = $request->date_to;
                $allOrders = $allOrders->filter(function ($order) use ($dateTo) {
                    return date('Y-m-d', strtotime($order->order_date)) <= $dateTo;
                });
            }

            // Phân trang thủ công
            $perPage = $request->get('per_page', 15);
            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;

            $total = $allOrders->count();
            $paginatedOrders = $allOrders->slice($offset, $perPage)->values();

            // Load items cho customer orders
            $customerOrderIds = $paginatedOrders
                ->where('order_type', 'customer')
                ->pluck('id')
                ->toArray();

            if (!empty($customerOrderIds)) {
                $customerItems = DB::table('customer_order_items')
                    ->whereIn('customer_order_id', $customerOrderIds)
                    ->get()
                    ->groupBy('customer_order_id');

                foreach ($paginatedOrders as $order) {
                    if ($order->order_type === 'customer') {
                        $items = $customerItems->get($order->id, collect());
                        $order->items = $items->values();

                        $order->grand_total = $items->sum(function ($item) {
                            return $item->quantity * $item->unit_price;
                        });

                        $order->total_items = $items->count();
                        $order->can_edit = $this->canEditOrder($order);
                    }
                }
            }

            // Load items cho ERP orders
            $erpOrderIds = $paginatedOrders
                ->where('order_type', 'erp')
                ->pluck('id')
                ->toArray();

            if (!empty($erpOrderIds)) {
                $erpItems = DB::table('erp_order_items')
                    ->whereIn('erp_order_id', $erpOrderIds)
                    ->where('gift_id', 0)
                    ->get()
                    ->groupBy('erp_order_id');

                foreach ($paginatedOrders as $order) {
                    if ($order->order_type === 'erp') {
                        $items = $erpItems->get($order->id, collect())->values();
                        $order->items = $items;
                        $order->total_items = $items->count();
                        $order->can_edit = false;
                    }
                }
            }

            // Get warehouses for filter
            $warehouses = DB::table('warehouse')
                ->select('id', 'name', 'code')
                ->orderBy('name')
                ->get();

            // Tạo pagination object thủ công
            $pagination = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedOrders,
                $total,
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );

            // Check if this is an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'html' => view('customer.orders.partials.order_table_rows', ['orders' => $pagination])->render(),
                    'pagination_data' => [
                        'current_page' => $pagination->currentPage(),
                        'last_page' => $pagination->lastPage(),
                        'total' => $pagination->total(),
                        'per_page' => $pagination->perPage()
                    ]
                ]);
            }

            return view('customer.orders.index', compact('pagination', 'warehouses'));
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ], 500);
            }

            return view('customer.orders.index', [
                'pagination' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15),
                'warehouses' => collect(),
                'error' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Kiểm tra đơn hàng có thể chỉnh sửa không
     * Đơn tạm (pending) và còn trong thời gian cho phép
     */
    protected function canEditOrder($order)
    {
        // Chỉ đơn pending mới có thể chỉnh sửa
        if ($order->sync_status !== 'pending') {
            return false;
        }

        // Nếu không có scheduled_sync_at thì không thể chỉnh sửa
        if (!$order->scheduled_sync_at) {
            return false;
        }

        // Kiểm tra thời gian hiện tại có trước scheduled_sync_at không
        return strtotime($order->scheduled_sync_at) > time();
    }

    public function detail(Request $request, $id, $source = null)
    {
        // Lấy thông tin customer hiện tại
        $user = Auth::user();
        $customerId = $user->id_customer ?? null;

        if (!$customerId) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Không tìm thấy thông tin khách hàng');
        }

        // Nếu không có source, tự động xác định từ đơn hàng
        if (!$source) {
            $erpOrder = DB::table('erp_orders')
                ->where('id', $id)
                ->where('customer_id', $customerId)
                ->exists();
            $source = $erpOrder ? 'erp' : 'customer';
        }

        // Lấy thông tin đơn hàng dựa trên source và đảm bảo thuộc về customer hiện tại
        if ($source === 'erp') {
            return $this->getErpOrderDetail($customerId, $id);
        } else {
            return $this->getCustomerOrderDetail($customerId, $id);
        }
    }

    /**
     * Lấy chi tiết đơn hàng customer
     */
    protected function getCustomerOrderDetail($customerId, $orderId)
    {
        $order = DB::table('customer_orders as co')
            ->leftJoin('customers as c', 'co.customer_id', '=', 'c.id')
            ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
            ->select(
                'co.id',
                'co.customer_id',
                'co.warehouse_id',
                'co.created_at as date',
                'co.sync_status',
                'co.scheduled_sync_at',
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
            ->where('co.id', $orderId)
            ->where('co.customer_id', $customerId)
            ->first();

        if (!$order) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Không tìm thấy đơn hàng');
        }

        // Lấy items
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
            ->where('coi.customer_order_id', $orderId)
            ->get();

        // Tính tổng tiền
        $order->grand_total = $orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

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

        // Lấy thông tin chi nhánh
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

        // Customer orders không có promotions và gifts
        $productPromotions = collect();
        $batchDatePromotions = collect();
        $orderPromotions = collect();
        $promotionGifts = collect();
        $giftItems = collect();
        $groupedGiftItems = collect();

        // Tính toán các giá trị tổng
        $subtotal = $orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $totalTax = 0;
        $totalDiscount = 0;
        $totalProductPromotionDiscount = 0;
        $totalBatchDatePromotionDiscount = 0;
        $totalOrderPromotionDiscount = 0;
        $totalPromotionDiscount = 0;

        // Tính tổng dư nợ của customer này
        $result = DB::table('erp_orders')
            ->selectRaw('SUM(grand_total) as total_grand, SUM(paid) as total_paid')
            ->where('customer_id', $customerId)
            ->first();

        $totalDebt = ($result->total_grand ?? 0) - ($result->total_paid ?? 0);

        $source = 'customer';

        return view('customer.orders.detail', compact(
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

    /**
     * Lấy chi tiết đơn hàng ERP
     */
    protected function getErpOrderDetail($customerId, $orderId)
    {
        // Lấy thông tin đơn hàng
        $order = DB::table('erp_orders')
            ->where('id', $orderId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$order) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Không tìm thấy đơn hàng');
        }

        // Lấy tất cả items
        $allItems = DB::table('erp_order_items')
            ->where('erp_order_id', $orderId)
            ->get();

        // Phân loại sản phẩm: gift_id = 0 là sản phẩm mua, gift_id != 0 là quà tặng
        $purchasedItems = $allItems->where('gift_id', 0);
        $giftItems = $allItems->where('gift_id', '!=', 0);

        // Lấy promotions
        $allPromotions = DB::table('erp_order_promotions')
            ->where('erp_order_id', $orderId)
            ->get();

        // Phân loại promotions theo type
        $productPromotions = $allPromotions->where('promotion_type', 'product');
        $batchDatePromotions = $allPromotions->where('promotion_type', 'batch_date');
        $orderPromotions = $allPromotions->where('promotion_type', 'total');

        // Lấy gifts từ bảng erp_promotion_gifts
        $promotionGifts = collect();
        if ($allPromotions->isNotEmpty()) {
            $promotionIds = $allPromotions->pluck('id')->toArray();
            $promotionGifts = DB::table('erp_promotion_gifts')
                ->whereIn('erp_order_promotion_id', $promotionIds)
                ->get()
                ->groupBy('erp_order_promotion_id');
        }

        // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
        $orderItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
            // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
            $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            })->map(function ($promotion) use ($promotionGifts) {
                $gifts = $promotionGifts->get($promotion->id, collect());
                $promotion->gifts = $gifts;
                return $promotion;
            })->values();

            // Tìm các khuyến mãi theo lô date áp dụng cho item này
            $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            })->map(function ($promotion) use ($promotionGifts) {
                $gifts = $promotionGifts->get($promotion->id, collect());
                $promotion->gifts = $gifts;
                return $promotion;
            })->values();

            $item->item_promotions = $itemPromotions;
            $item->batch_date_promotions = $batchDateItemPromotions;
            return $item;
        })->values();

        // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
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

        // Lấy thông tin chi nhánh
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

        // Tính toán các giá trị tổng
        $subtotal = $orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $totalTax = $orderItems->sum('item_tax');
        $totalDiscount = $orderItems->sum('item_discount');

        $totalProductPromotionDiscount = $productPromotions->sum('discount_total');
        $totalBatchDatePromotionDiscount = $batchDatePromotions->sum('discount_total');
        $totalOrderPromotionDiscount = $orderPromotions->sum('discount_total');
        $totalPromotionDiscount = $totalProductPromotionDiscount + $totalBatchDatePromotionDiscount + $totalOrderPromotionDiscount;

        // Tính tổng dư nợ của customer này
        $result = DB::table('erp_orders')
            ->selectRaw('SUM(grand_total) as total_grand, SUM(paid) as total_paid')
            ->where('customer_id', $customerId)
            ->first();

        $totalDebt = ($result->total_grand ?? 0) - ($result->total_paid ?? 0);

        $source = 'erp';

        return view('customer.orders.detail', compact(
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

    public function editTempOrder($id)
    {
        // Lấy thông tin customer hiện tại
        $user = Auth::user();
        $customerId = $user->id_customer ?? null;

        if (!$customerId) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Không tìm thấy thông tin khách hàng');
        }

        // Lấy đơn hàng tạm
        $order = DB::table('customer_orders')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->where('sync_status', 'pending')
            ->first();

        if (!$order) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Không tìm thấy đơn hàng tạm hoặc đơn hàng không thể chỉnh sửa');
        }

        // Kiểm tra thời gian có thể chỉnh sửa
        $canEdit = $this->canEditOrder($order);
        if (!$canEdit) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Đơn hàng đã vượt quá thời gian cho phép chỉnh sửa');
        }

        // Lấy items của đơn hàng
        $orderItems = DB::table('customer_order_items')
            ->where('customer_order_id', $id)
            ->get();


        return view('customer.orders.edit', compact('order', 'orderItems'));
    }

    /**
     * API: Cập nhật đơn hàng tạm
     */
    public function updateTempOrder(Request $request, $id)
    {
        //i want remove all log
        try {
            // Lấy thông tin customer hiện tại
            $user = Auth::user();
            $customerId = $user->id_customer ?? null;

            if (!$customerId) {
                // \Log::warning('[updateTempOrder] No customer ID found', ['user_id' => $user->id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin khách hàng'
                ], 403);
            }

            // Kiểm tra đơn hàng tồn tại và thuộc về customer
            $order = DB::table('customer_orders')
                ->where('id', $id)
                ->where('customer_id', $customerId)
                ->first();

            if (!$order) {

                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng'
                ], 404);
            }

            // Chỉ cho phép sửa khi đang pending hoặc failed
            $allowedStatuses = ['pending', 'failed', 'retry'];
            if (!in_array($order->sync_status, $allowedStatuses)) {

                return response()->json([
                    'success' => false,
                    'message' => 'Không thể sửa đơn hàng đã được xử lý',
                    'sync_status' => $order->sync_status
                ], 400);
            }

            // Kiểm tra thời gian có thể chỉnh sửa (chỉ cho pending)
            if ($order->sync_status === 'pending') {
                $canEdit = $this->canEditOrder($order);
                if (!$canEdit) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Đơn hàng đã vượt quá thời gian cho phép chỉnh sửa'
                    ], 403);
                }
            }

            // Validate request
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer',
                'items.*.product_name' => 'required|string|max:255',
                'items.*.product_code' => 'required|string|max:100',
                'items.*.unit_name' => 'required|string|max:50',
                'items.*.quantity' => 'required|numeric|min:0.0001',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);

            $oldOrder = (array) $order;

            $oldItems = DB::table('customer_order_items')
                ->where('customer_order_id', $id)
                ->get()
                ->toArray();

            DB::beginTransaction();


            try {
                // Xóa các items cũ
                DB::table('customer_order_items')
                    ->where('customer_order_id', $id)
                    ->delete();

                // Thêm items mới và tính tổng
                $grandTotal = 0;
                $itemsData = [];

                foreach ($validated['items'] as $item) {
                    $totalPrice = $item['quantity'] * $item['unit_price'];
                    $grandTotal += $totalPrice;

                    $itemsData[] = [
                        'customer_order_id' => $id,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'product_code' => $item['product_code'],
                        'product_unit_code' => $item['unit_name'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'created_at' => time(), // Unix timestamp vì cột là int
                    ];
                }

                // Insert tất cả items
                DB::table('customer_order_items')->insert($itemsData);



                // Cập nhật đơn hàng
                $updateData = [
                    'updated_at' => now(),
                ];

                // Reset sync status nếu đang failed/retry
                if (in_array($order->sync_status, ['failed', 'retry'])) {
                    $updateData['sync_status'] = 'pending';
                    $updateData['sync_attempts'] = 0;
                    $updateData['erp_error'] = null;

                    // Tính lại scheduled_sync_at nếu cần
                    if ($order->scheduled_sync_at && strtotime($order->scheduled_sync_at) < time()) {
                        $updateData['scheduled_sync_at'] = date('Y-m-d H:i:s', strtotime('+5 minutes'));
                    }
                }

                DB::table('customer_orders')
                    ->where('id', $id)
                    ->update($updateData);

                DB::commit();

                AuditLog::create([
                    'user_id' => null,
                    'customer_id' => $customerId,
                    'action' => 'update',
                    'table_name' => 'customer_orders',
                    'record_id' => $id,
                    'old_data' => [
                        'order' => $oldOrder,
                        'products' => $oldItems
                    ],
                    'new_data' => [
                        'products' => $itemsData,
                        'update_data' => $updateData
                    ],
                    'ip_address' => $request->ip()
                ]);


                return response()->json([
                    'success' => true,
                    'message' => 'Cập nhật đơn hàng thành công',
                    'data' => [
                        'order_id' => $id,
                        'grand_total' => $grandTotal,
                        'items_count' => count($itemsData),
                        'sync_status' => $updateData['sync_status'] ?? $order->sync_status,
                        'scheduled_sync_at' => $updateData['scheduled_sync_at'] ?? $order->scheduled_sync_at
                    ]
                ]);
            } catch (\Exception $e) {
                DB::rollBack();

                throw $e;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật đơn hàng: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Lấy chi tiết đơn hàng dạng JSON
     */
    public function getOrderDetailJson(Request $request, $id)
    {
        try {
            // Lấy thông tin customer hiện tại
            $user = Auth::user();
            $customerId = $user->id_customer ?? null;

            if (!$customerId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin khách hàng'
                ], 403);
            }

            // Tự động xác định source từ đơn hàng
            $erpOrder = DB::table('erp_orders')
                ->where('id', $id)
                ->where('customer_id', $customerId)
                ->exists();
            $source = $erpOrder ? 'erp' : 'customer';

            // Lấy thông tin đơn hàng dựa trên source và đảm bảo thuộc về customer hiện tại
            if ($source === 'erp') {
                return $this->getErpOrderDetailJson($customerId, $id);
            } else {
                return $this->getCustomerOrderDetailJson($customerId, $id);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy chi tiết đơn hàng: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy chi tiết đơn hàng customer dạng JSON
     */
    protected function getCustomerOrderDetailJson($customerId, $orderId)
    {
        $order = DB::table('customer_orders as co')
            ->leftJoin('customers as c', 'co.customer_id', '=', 'c.id')
            ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
            ->select(
                'co.id',
                'co.customer_id',
                'co.warehouse_id',
                'co.created_at as date',
                'co.sync_status',
                'co.scheduled_sync_at',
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
                DB::raw("0 as paid"),
                DB::raw("NULL as note")
            )
            ->where('co.id', $orderId)
            ->where('co.customer_id', $customerId)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Lấy items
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
            ->where('coi.customer_order_id', $orderId)
            ->get();

        // Tính tổng tiền
        $order->grand_total = $orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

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

        return response()->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'source' => 'customer',
                'customerInfo' => $customerInfo,
                'orderItems' => $orderItems->map(function ($item) {
                    $item->item_promotions = [];
                    $item->batch_date_promotions = [];
                    return $item;
                }),
                'orderPromotions' => [],
                'groupedGiftItems' => [],
            ]
        ]);
    }

    /**
     * Lấy chi tiết đơn hàng ERP dạng JSON
     */
    protected function getErpOrderDetailJson($customerId, $orderId)
    {
        // Lấy thông tin đơn hàng
        $order = DB::table('erp_orders')
            ->where('id', $orderId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Lấy tất cả items
        $allItems = DB::table('erp_order_items')
            ->where('erp_order_id', $orderId)
            ->get();

        // Phân loại sản phẩm: gift_id = 0 là sản phẩm mua, gift_id != 0 là quà tặng
        $purchasedItems = $allItems->where('gift_id', 0);
        $giftItems = $allItems->where('gift_id', '!=', 0);

        // Lấy promotions
        $allPromotions = DB::table('erp_order_promotions')
            ->where('erp_order_id', $orderId)
            ->get();

        // Phân loại promotions theo type
        $productPromotions = $allPromotions->where('promotion_type', 'product');
        $batchDatePromotions = $allPromotions->where('promotion_type', 'batch_date');
        $orderPromotions = $allPromotions->where('promotion_type', 'total');

        // Lấy gifts từ bảng erp_promotion_gifts
        $promotionGifts = collect();
        if ($allPromotions->isNotEmpty()) {
            $promotionIds = $allPromotions->pluck('id')->toArray();
            $promotionGifts = DB::table('erp_promotion_gifts')
                ->whereIn('erp_order_promotion_id', $promotionIds)
                ->get()
                ->groupBy('erp_order_promotion_id');
        }

        // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
        $orderItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
            // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
            $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            })->map(function ($promotion) use ($promotionGifts) {
                $gifts = $promotionGifts->get($promotion->id, collect());
                $promotion->gifts = $gifts->values();
                return $promotion;
            })->values();

            // Tìm các khuyến mãi theo lô date áp dụng cho item này
            $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            })->map(function ($promotion) use ($promotionGifts) {
                $gifts = $promotionGifts->get($promotion->id, collect());
                $promotion->gifts = $gifts->values();
                return $promotion;
            })->values();

            $item->item_promotions = $itemPromotions;
            $item->batch_date_promotions = $batchDateItemPromotions;
            return $item;
        })->values();

        // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
        $orderPromotions = $orderPromotions->map(function ($promotion) use ($promotionGifts) {
            $gifts = $promotionGifts->get($promotion->id, collect());
            $promotion->gifts = $gifts->values();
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

        return response()->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'source' => 'erp',
                'customerInfo' => $customerInfo,
                'orderItems' => $orderItems,
                'orderPromotions' => $orderPromotions,
                'groupedGiftItems' => $groupedGiftItems,
            ]
        ]);
    }
}
