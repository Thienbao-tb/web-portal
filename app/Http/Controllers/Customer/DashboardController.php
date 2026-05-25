<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Lấy đơn hàng gần đây để hiển thị trên dashboard
        $recentOrders = $this->getRecentOrdersData(5);

        // Lấy thống kê dashboard
        $stats = $this->getDashboardStats();

        return view('customer.dashboard.index', compact('recentOrders', 'stats'));
    }

    /**
     * API: Lấy thống kê dashboard
     */
    public function getStats(Request $request)
    {
        try {
            $stats = $this->getDashboardStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tính toán thống kê dashboard từ bảng erp_orders
     */
    protected function getDashboardStats()
    {
        $user = Auth::user();
        $customerId = $user->id_customer ?? null;

        if (!$customerId) {
            return [
                'orders_this_month' => 0,
                'orders_last_month' => 0,
                'orders_diff' => 0,
                'total_this_month' => 0,
                'total_this_month_formatted' => '0',
                'avg_per_order' => 0,
                'avg_per_order_formatted' => '0',
                'current_debt' => 0,
                'current_debt_formatted' => '0',
                'order_status_counts' => [
                    'pending' => 0,
                    'delivering' => 0,
                    'completed' => 0,
                    'delivery_failed' => 0,
                ]
            ];
        }

        // Lấy tháng hiện tại và tháng trước
        $currentMonthStart = date('Y-m-01');
        $currentMonthEnd = date('Y-m-t');
        $lastMonthStart = date('Y-m-01', strtotime('-1 month'));
        $lastMonthEnd = date('Y-m-t', strtotime('-1 month'));

        // 1. Số đơn hàng tháng này
        $ordersThisMonth = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->count();

        // 2. Số đơn hàng tháng trước (để so sánh)
        $ordersLastMonth = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereBetween('date', [$lastMonthStart, $lastMonthEnd])
            ->count();

        // 3. Tổng tiền mua hàng tháng này
        $totalThisMonth = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->sum('grand_total') ?? 0;

        // 4. Trung bình mỗi đơn
        $avgPerOrder = $ordersThisMonth > 0 ? $totalThisMonth / $ordersThisMonth : 0;

        // 5. Công nợ hiện tại (tổng grand_total - tổng paid)
        $debtResult = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->selectRaw('SUM(grand_total) as total_grand, SUM(paid) as total_paid')
            ->first();

        $currentDebt = ($debtResult->total_grand ?? 0) - ($debtResult->total_paid ?? 0);

        // 6. Thống kê theo trạng thái đơn hàng (tất cả thời gian, chưa hoàn thành)
        $orderStatusCounts = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->select('sale_status', DB::raw('COUNT(*) as count'))
            ->groupBy('sale_status')
            ->pluck('count', 'sale_status')
            ->toArray();

        return [
            'orders_this_month' => $ordersThisMonth,
            'orders_last_month' => $ordersLastMonth,
            'orders_diff' => $ordersThisMonth - $ordersLastMonth,
            'total_this_month' => $totalThisMonth,
            'total_this_month_formatted' => $this->formatCurrency($totalThisMonth),
            'avg_per_order' => $avgPerOrder,
            'avg_per_order_formatted' => $this->formatCurrency($avgPerOrder),
            'current_debt' => $currentDebt,
            'current_debt_formatted' => $this->formatCurrency($currentDebt),
            'order_status_counts' => [
                'pending' => $orderStatusCounts['pending'] ?? 0,
                'delivering' => $orderStatusCounts['delivering'] ?? 0,
                'completed' => $orderStatusCounts['completed'] ?? 0,
                'delivery_failed' => $orderStatusCounts['delivery_failed'] ?? 0,
            ]
        ];
    }

    /**
     * API: Lấy đơn hàng gần đây cho dashboard
     */
    public function getRecentOrders(Request $request)
    {
        try {
            $limit = $request->get('limit', 5);
            $recentOrders = $this->getRecentOrdersData($limit);

            return response()->json([
                'success' => true,
                'data' => $recentOrders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy dữ liệu đơn hàng gần đây
     */
    protected function getRecentOrdersData($limit = 5)
    {
        $user = Auth::user();
        $customerId = $user->id_customer ?? null;

        if (!$customerId) {
            return collect();
        }

        // Lấy danh sách erp_order_id đã tồn tại trong erp_orders
        $existingErpOrderIds = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereNotNull('customer_order_id')
            ->pluck('customer_order_id')
            ->toArray();

        // Lấy customer orders (pending hoặc completed nhưng chưa có trong erp_orders)
        $customerOrders = DB::table('customer_orders as co')
            ->leftJoin('warehouse as w', 'co.warehouse_id', '=', 'w.id')
            ->where('co.customer_id', $customerId)
            ->where(function ($query) use ($existingErpOrderIds) {
                $query->where('co.sync_status', 'pending')
                    ->orWhere(function ($subQuery) use ($existingErpOrderIds) {
                        $subQuery->where('co.sync_status', 'completed');
                        if (!empty($existingErpOrderIds)) {
                            $subQuery->whereNotIn('co.id', $existingErpOrderIds);
                        }
                    });
            })
            ->select(
                'co.id',
                DB::raw("'customer' as order_type"),
                'co.customer_id',
                'co.warehouse_id',
                'w.name as warehouse_name',
                'co.sync_status',
                'co.erp_reference_no',
                'co.created_at as order_date',
                DB::raw("COALESCE(co.erp_reference_no, CONCAT('TEMP-', co.id)) as reference_no"),
                DB::raw("NULL as grand_total"),
                DB::raw("NULL as sale_status"),
                DB::raw("NULL as payment_status")
            )
            ->get();

        // Tính grand_total cho customer orders
        $customerOrders = $customerOrders->map(function ($order) {
            $total = DB::table('customer_order_items')
                ->where('customer_order_id', $order->id)
                ->selectRaw('SUM(quantity * unit_price) as total')
                ->value('total');
            $order->grand_total = $total ?? 0;
            return $order;
        });

        // Lấy ERP orders
        $erpOrders = DB::table('erp_orders as eo')
            ->leftJoin('warehouse as w', 'eo.warehouse_id', '=', 'w.id')
            ->where('eo.customer_id', $customerId)
            ->select(
                'eo.id',
                DB::raw("'erp' as order_type"),
                'eo.customer_id',
                'eo.warehouse_id',
                'w.name as warehouse_name',
                DB::raw("NULL as sync_status"),
                'eo.reference_no as erp_reference_no',
                'eo.date as order_date',
                'eo.reference_no',
                'eo.grand_total',
                'eo.sale_status',
                'eo.payment_status'
            )
            ->get();

        // Gộp và sắp xếp theo thời gian, lấy $limit đơn gần nhất
        $allOrders = $customerOrders->concat($erpOrders)
            ->sortByDesc('order_date')
            ->take($limit)
            ->values();

        // Format dữ liệu cho view
        $allOrders = $allOrders->map(function ($order) {
            // Xác định trạng thái hiển thị
            if ($order->order_type === 'customer') {
                if ($order->sync_status === 'pending') {
                    $order->status_text = 'Đơn tạm';
                    $order->status_class = 'bg-secondary';
                } elseif ($order->sync_status === 'completed') {
                    $order->status_text = 'Đơn mới';
                    $order->status_class = 'bg-primary';
                } else {
                    $order->status_text = 'Không xác định';
                    $order->status_class = 'bg-secondary';
                }
            } else {
                switch ($order->sale_status) {
                    case 'pending':
                        $order->status_text = 'Đang xử lý';
                        $order->status_class = 'bg-warning';
                        break;
                    case 'delivering':
                        $order->status_text = 'Đang giao';
                        $order->status_class = 'bg-info';
                        break;
                    case 'completed':
                        $order->status_text = 'Đã giao';
                        $order->status_class = 'bg-success';
                        break;
                    case 'delivery_failed':
                        $order->status_text = 'Giao thất bại';
                        $order->status_class = 'bg-danger';
                        break;
                    default:
                        $order->status_text = 'Không xác định';
                        $order->status_class = 'bg-secondary';
                }
            }

            // Format ngày
            $order->formatted_date = date('d/m/Y', strtotime($order->order_date));

            // Format số tiền
            $order->formatted_total = $this->formatCurrency($order->grand_total);

            return $order;
        });

        return $allOrders;
    }

    /**
     * Format số tiền thành dạng rút gọn (VD: 1.5M, 500K)
     */
    protected function formatCurrency($amount)
    {
        if ($amount >= 1000000000) {
            return number_format($amount) . '';
        } elseif ($amount >= 1000000) {
            return number_format($amount) . '';
        } elseif ($amount >= 1000) {
            return number_format($amount) . '';
        }
        return number_format($amount, 0);
    }
}
