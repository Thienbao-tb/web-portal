<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        try {
            $customer = Auth::user();
            $customerId = $customer->id_customer;
            $tab = $request->get('tab', 'theo-ngay');

            // Calculate summary statistics
            $summary = $this->getSummaryStatistics($customerId);


            // Get data based on active tab
            $tabData = $this->getTabDataForView($tab, $customerId, $request);

            // Get warehouse list for filters
            $warehouses = DB::table('warehouse')
                ->select('id', 'name', 'code')
                ->orderBy('name')
                ->get();

            return view('customer.invoices.index', array_merge($summary, $tabData, [
                'tab' => $tab,
                'warehouses' => $warehouses
            ]));
        } catch (\Exception $e) {
            Log::error('Invoice index error: ' . $e->getMessage());
            return view('customer.invoices.index')->with('error', 'Không thể tải dữ liệu');
        }
    }

    /**
     * Calculate summary statistics for cards
     */
    private function getSummaryStatistics($customerId)
    {
        $totalAmount = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->where('sale_status', '!=', 'delivery_failed')
            ->sum('grand_total');

        $totalPaid = DB::table('erp_orders')
            ->where('customer_id',  $customerId)
            ->where('sale_status', '!=', 'delivery_failed')
            ->whereIn('payment_status', ['paid', 'dathanhtoan'])
            ->sum('paid');

        $totalOrders = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->count();

        return [
            'totalAmount' => $totalAmount,
            'totalPaid' => $totalPaid,
            'totalDebt' => $totalAmount - $totalPaid,
            'totalOrders' => $totalOrders,
        ];
    }

    private function getTabDataForView($tab, $customerId, Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $paymentStatus = $request->get('payment_status');
        $warehouseId = $request->get('warehouse_id');

        $data = [
            'dailyOrders' => collect(),
            'invoiceItems' => collect(),
            'orders' => collect(),
            'payments' => collect(),
        ];

        switch ($tab) {
            case 'theo-ngay':
                $data['dailyOrders'] = $this->getDailyOrdersSummary($customerId, $startDate, $endDate, $paymentStatus, $warehouseId);
                break;
            case 'hoa-don':
                $data['invoiceItems'] = $this->getInvoiceItems($customerId, $startDate, $endDate, $warehouseId);
                break;
            case 'don-hang':
                $data['orders'] = $this->getOrders($customerId, $startDate, $endDate, $paymentStatus, $warehouseId);
                break;
            case 'thanh-toan':
                $data['payments'] = $this->getPayments($customerId);
                break;
        }

        return $data;
    }

    /**
     * Apply common filters to order query
     */
    private function applyOrderFilters($query, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        if ($startDate) {
            $query->whereDate('o.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('o.date', '<=', $endDate);
        }
        if ($paymentStatus === 'paid') {
            $query->whereIn('o.payment_status', ['paid', 'dathanhtoan']);
        } elseif ($paymentStatus === 'unpaid') {
            $query->where('o.payment_status', 'chuathanhoan');
        }
        if ($warehouseId) {
            $query->where('o.warehouse_id', $warehouseId);
        }

        return $query;
    }

    private function getDailyOrdersSummary($customerId, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
            ->where('o.customer_id', $customerId);

        $query = $this->applyOrderFilters($query, $startDate, $endDate, $paymentStatus, $warehouseId);

        return $query->select(
            DB::raw('DATE(o.date) as date'),
            'o.id as order_id',
            'o.grand_total',
            'o.paid',
            'o.payment_status',
            'w.name as warehouse_name',
            'oi.*'
        )
            ->orderBy('o.date', 'desc')
            ->get()
            ->groupBy(function ($row) {
                return $row->date;
            })
            ->map(function ($items) {
                $orders = $items->unique('order_id');
                $grandTotal = $orders->sum('grand_total');
                $paid = $orders->sum('paid');

                return [
                    'date' => $items->first()->date,
                    'warehouse_name' => $items->first()->warehouse_name ?? 'Không có kho',
                    'products' => $items->map(function ($item) {
                        return [
                            'product_name' => $item->product_name,
                            'product_type' => $item->product_type,
                            'product_unit_code' => $item->product_unit_code,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price,
                            'subtotal' => $item->subtotal,
                        ];
                    }),
                    'total_amount' => $grandTotal,
                    'paid_amount' => $paid,
                    'debt_amount' => $grandTotal - $paid,
                    'total_quantity' => $items->sum('quantity'),
                    'total_items' => $items->count(),
                ];
            })
            ->values();
    }


    private function getInvoiceItems($customerId, $startDate = null, $endDate = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->select(
                'o.id as order_id',
                'o.date',
                'o.grand_total',
                'o.paid',
                'o.payment_status',
                'oi.product_name',
                'oi.product_type',
                'oi.product_unit_code',
                'oi.quantity',
                'oi.unit_price',
                'oi.subtotal'
            )
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->where('o.customer_id', $customerId);

        if ($startDate) {
            $query->whereDate('o.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('o.date', '<=', $endDate);
        }
        if ($warehouseId) {
            $query->where('o.warehouse_id', $warehouseId);
        }

        return $query->orderBy('o.date', 'desc')->get();
    }

    private function getOrders($customerId, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
            ->where('o.customer_id', $customerId);

        $query = $this->applyOrderFilters($query, $startDate, $endDate, $paymentStatus, $warehouseId);

        $rows = $query->select(
            'o.id as order_id',
            'o.date',
            'o.grand_total',
            'o.reference_no',
            'o.created_by',
            'o.sales_name',
            'o.sale_status',
            'o.paid',
            'o.payment_status',
            'o.warehouse_id',
            'w.name as warehouse_name',
            'w.code as warehouse_code',
            'oi.id as item_id',
            'oi.product_id',
            'oi.product_code',
            'oi.product_name',
            'oi.product_type',
            'oi.product_unit_code',
            'oi.quantity',
            'oi.unit_price',
            'oi.subtotal'
        )
            ->orderBy('o.date', 'desc')
            ->get();

        return $rows->groupBy('order_id')
            ->map(function ($orderItems) {
                $first = $orderItems->first();

                return [
                    'order_id' => $first->order_id,
                    'date' => $first->date,
                    'reference_no' => $first->reference_no,
                    'sale_status' => $first->sale_status,
                    'payment_status' => $first->payment_status,
                    'created_by' => $first->created_by,
                    'sales_name' => $first->sales_name,
                    'warehouse_id' => $first->warehouse_id,
                    'warehouse_name' => $first->warehouse_name ?? 'Không có kho',
                    'warehouse_code' => $first->warehouse_code ?? 'N/A',
                    'grand_total' => $first->grand_total,
                    'paid' => $first->paid,
                    'debt' => $first->grand_total - $first->paid,
                    'items' => $orderItems->map(function ($item) {
                        return [
                            'item_id' => $item->item_id,
                            'product_id' => $item->product_id,
                            'product_code' => $item->product_code,
                            'product_name' => $item->product_name,
                            'product_type' => $item->product_type,
                            'product_unit_code' => $item->product_unit_code,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price,
                            'subtotal' => $item->subtotal,
                        ];
                    })->values(),
                    'total_quantity' => $orderItems->sum('quantity'),
                    'total_items' => $orderItems->count(),
                ];
            })
            ->values();
    }
    private function getPayments($customerId)
    {
        return DB::table('scodeweb_payments as pm')
            ->join('erp_orders as sale', 'pm.sale_id', '=', 'sale.id')
            ->where('sale.customer_id', $customerId)
            ->select(
                'pm.id',
                'pm.date',
                'pm.amount',
                'pm.paid_by',
                'pm.reference_no',
                'pm.created_by',
                'sale.reference_no as sale_reference'
            )
            ->orderBy('pm.date', 'desc')
            ->get();
    }



    /**
     * API endpoint để lấy dữ liệu tab qua AJAX
     */
    public function getTabData(Request $request)
    {
        try {
            $customer = Auth::user();
            $customerId = $customer->id_customer;
            $tab = $request->get('tab', 'theo-ngay');

            $data = $this->getTabDataInternal($tab, $customerId, $request);

            return response()->json([
                'success' => true,
                'data' => $data,
                'tab' => $tab
            ]);
        } catch (\Exception $e) {
            Log::error('Invoice getTabData error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể tải dữ liệu'
            ], 500);
        }
    }

    /**
     * API endpoint để lấy thống kê tổng quan
     */
    public function getSummary(Request $request)
    {
        try {
            $customer = Auth::user();
            $customerId = $customer->id_customer;

            $summary = $this->getSummaryStatistics($customerId);

            return response()->json([
                'success' => true,
                'data' => $summary
            ]);
        } catch (\Exception $e) {
            Log::error('Invoice getSummary error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể tải dữ liệu'
            ], 500);
        }
    }

    private function getTabDataInternal($tab, $customerId, Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $paymentStatus = $request->get('payment_status');
        $warehouseId = $request->get('warehouse_id');

        switch ($tab) {
            case 'theo-ngay':
                return [
                    'dailyOrders' => $this->getDailyOrdersSummary($customerId, $startDate, $endDate, $paymentStatus, $warehouseId)
                ];
            case 'hoa-don':
                return [
                    'invoiceItems' => $this->getInvoiceItems($customerId, $startDate, $endDate, $warehouseId)
                ];
            case 'don-hang':
                return [
                    'orders' => $this->getOrders($customerId, $startDate, $endDate, $paymentStatus, $warehouseId)
                ];
            case 'thanh-toan':
                return [
                    'payments' => $this->getPayments($customerId)
                ];
            default:
                return [];
        }
    }
}
