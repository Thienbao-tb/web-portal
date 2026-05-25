<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Http\Request;
use App\Exports\CustomerReportByDayExport;
use App\Exports\CustomerDebtInvoiceExport;
use App\Exports\CustomerPaymentsExport;
use App\Exports\CustomerOrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerController extends Controller
{

    /**
     * Display customer list page
     */
    public function index()
    {
        return view('admin.customer.index');
    }

    /**
     * Get customers list with server-side pagination
     */
    public function getList(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 25);
            $page = $request->get('page', 1);
            $search = $request->get('search', '');
            $sortColumn = $request->get('sort_column', 'id');
            $sortDirection = $request->get('sort_direction', 'desc');

            // Validate sort column to prevent SQL injection
            $allowedSortColumns = ['id', 'customer_code', 'name', 'email', 'phone', 'deposit_amount', 'award_points', 'nobandau'];
            if (!in_array($sortColumn, $allowedSortColumns)) {
                $sortColumn = 'id';
            }

            $query = DB::table('customers')
                ->leftJoin('warehouse', 'customers.warehouse_id', '=', 'warehouse.id')
                ->select(
                    'customers.id',
                    'customers.customer_code',
                    'customers.name',
                    'customers.email',
                    'customers.phone',
                    'customers.warehouse_id',
                    'customers.customer_group_name',
                    'customers.vat_no',
                    'customers.address',
                    'customers.address_new',
                    'warehouse.name as warehouse_name',
                    'warehouse.code as warehouse_code'
                );

            // Apply search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('customers.customer_code', 'like', "%{$search}%")
                        ->orWhere('customers.name', 'like', "%{$search}%")
                        ->orWhere('customers.email', 'like', "%{$search}%")
                        ->orWhere('customers.phone', 'like', "%{$search}%")
                        ->orWhere('customers.vat_no', 'like', "%{$search}%");
                });
            }

            // Get total count for pagination
            $total = $query->count();

            // Apply sorting
            $query->orderBy('customers.' . $sortColumn, $sortDirection);

            // Apply pagination (unless showing all)
            if ($perPage != -1) {
                $query->skip(($page - 1) * $perPage)->take($perPage);
            }

            $customers = $query->get();

            return response()->json([
                'success' => true,
                'data' => $customers,
                'pagination' => [
                    'total' => $total,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'last_page' => $perPage == -1 ? 1 : ceil($total / $perPage),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching customers list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể tải danh sách khách hàng: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get customer details
     */
    public function show($id)
    {
        try {
            $customer = DB::table('customers')
                ->leftJoin('warehouse', 'customers.warehouse_id', '=', 'warehouse.id')
                // ->leftJoin('customer_groups', 'customers.customer_group_id', '=', 'customer_groups.id')
                ->select(
                    'customers.*',
                    'warehouse.name as warehouse_name',
                    'warehouse.code as warehouse_code',
                    // 'customer_groups.name as customer_group_name'
                )
                ->where('customers.id', $id)
                ->first();

            if (!$customer) {
                return response()->json(['error' => 'Khách hàng không tồn tại'], 404);
            }
            return response()->json($customer);
        } catch (\Exception $e) {
            Log::error('Error fetching customer details: ' . $e->getMessage());
            return response()->json(['error' => 'Không thể tải thông tin khách hàng'], 500);
        }
    }

    public function report($id, Request $request)
    {
        $tab = $request->get('tab', 'theo-ngay');

        // ===== DATA CHUNG (mặc định) =====
        $totalAmount = DB::table('erp_orders')
            ->where('customer_id', $id)
            ->whereNotNull('app_code')
            ->sum('grand_total');


        $totalPaid = DB::table('erp_orders')
            ->where('customer_id', $id)
            ->whereNotNull('app_code')
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $totalDebt = $totalAmount - $totalPaid;

        $totalOrders = DB::table('erp_orders')
            ->where('customer_id', $id)
            ->whereNotNull('app_code')
            ->count();

        // ===== DATA RIÊNG THEO TAB =====
        $ordersByDayWarehouse = collect();
        $debtInvoices = collect();
        $orders = collect();
        $payments = collect();

        if ($tab === 'theo-ngay') {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $paymentStatus = $request->get('payment_status');
            $warehouseId = $request->get('warehouse_id');
            $ordersByDayWarehouse = $this->getOrdersByDay($id, $startDate, $endDate, $paymentStatus, $warehouseId);

            // Tính lại tổng theo bộ lọc cho tab theo-ngay
            $filteredTotals = $this->getTotalsFiltered($id, $startDate, $endDate, $paymentStatus, $warehouseId);
            $totalAmount = $filteredTotals['totalAmount'];
            $totalPaid = $filteredTotals['totalPaid'];
            $totalDebt = $filteredTotals['totalDebt'];
            $totalOrders = $filteredTotals['totalOrders'];
        } elseif ($tab === 'hoa-don') {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $warehouseId = $request->get('warehouse_id');
            $debtInvoices = $this->getDebtInvoices($id, $startDate, $endDate, $warehouseId);
        } elseif ($tab === 'don-hang') {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $paymentStatus = $request->get('payment_status');
            $warehouseId = $request->get('warehouse_id');
            $orders = $this->getOrders($id, $startDate, $endDate, $paymentStatus, $warehouseId);
        } elseif ($tab === 'thanh-toan') {
            $payments = $this->getCustomerPayments($id);
        }

        // Lấy danh sách kho
        $warehouses = DB::table('warehouse')->select('id', 'name', 'code')->orderBy('name')->get();

        return view('admin.customer.report', compact(
            'totalAmount',
            'totalPaid',
            'totalDebt',
            'totalOrders',
            'ordersByDayWarehouse',
            'debtInvoices',
            'orders',
            'payments',
            'tab',
            'id',
            'warehouses'
        ));
    }


    // Method lấy data theo ngày (có filter theo khoảng thời gian, trạng thái thanh toán và kho)
    private function getOrdersByDay($customerId, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
            ->where('o.customer_id', $customerId)
            ->whereNotNull('o.app_code');

        // Apply date filter
        if ($startDate) {
            $query->whereDate('o.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('o.date', '<=', $endDate);
        }

        // Apply payment status filter
        if ($paymentStatus === 'paid') {
            $query->where('o.payment_status', 'paid');
        } elseif ($paymentStatus === 'unpaid') {
            $query->where('o.payment_status', 'chuathanhtoan');
        }

        // Apply warehouse filter
        if ($warehouseId) {
            $query->where('o.warehouse_id', $warehouseId);
        }

        return $query->select(
            DB::raw('DATE(o.date) as ngay'),
            'o.id as order_id',
            'o.grand_total',
            'o.payment_status',
            'o.warehouse_id',
            'w.name as warehouse_name',
            'w.code as warehouse_code',
            'oi.*'
        )
            ->orderBy('o.date', 'desc')
            ->get()
            ->groupBy(function ($row) {
                $warehouseId = $row->warehouse_id ?? 'null';
                return $row->ngay . '|' . $warehouseId;
            })
            ->map(function ($items, $key) {
                $orders = $items->unique('order_id');

                return [
                    'group_key' => $key,
                    'ngay' => $items->first()->ngay,
                    'warehouse_id' => $items->first()->warehouse_id,
                    'warehouse_name' => $items->first()->warehouse_name ?? 'Không có kho',
                    'warehouse_code' => $items->first()->warehouse_code ?? 'N/A',
                    'tien_mua' => $orders->sum('grand_total'),
                    'da_thanh_toan' => $orders
                        ->where('payment_status', 'paid')
                        ->sum('grand_total'),
                    'chua_thanh_toan' => $orders
                        ->where('payment_status', '!=', 'paid')
                        ->sum('grand_total'),
                    'items' => $items->map(function ($item) {
                        return [
                            'order_id' => $item->order_id,
                            'product_id' => $item->product_id,
                            'product_name' => $item->product_name,
                            'product_unit_code' => $item->product_unit_code,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->subtotal,
                            'unit_price' => $item->unit_price,
                        ];
                    })->values()
                ];
            })
            ->values();
    }

    // Method lấy hóa đơn công nợ (có filter theo ngày và kho)
    private function getDebtInvoices($customerId, $startDate = null, $endDate = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->select(
                'o.id as order_id',
                'o.date',
                'o.grand_total',
                'o.paid',
                'o.payment_status',
                'o.warehouse_id',
                'w.name as warehouse_name',
                'w.code as warehouse_code',
                'oi.*'
            )
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
            ->where('o.customer_id', $customerId)
            ->whereNotNull('o.app_code');

        // Apply date filter
        if ($startDate) {
            $query->whereDate('o.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('o.date', '<=', $endDate);
        }

        // Apply warehouse filter
        if ($warehouseId) {
            $query->where('o.warehouse_id', $warehouseId);
        }

        $items = $query->orderBy('o.date', 'desc')->get();

        // Group theo order_id để hiển thị theo từng đơn hàng
        return $items->groupBy('order_id')->map(function ($orderItems, $orderId) {
            $firstItem = $orderItems->first();

            return [
                'order_id' => $orderId,
                'order_date' => $firstItem->date,
                'grand_total' => $firstItem->grand_total,
                'paid' => $firstItem->paid,
                'debt' => $firstItem->grand_total - $firstItem->paid,
                'payment_status' => $firstItem->payment_status,
                'warehouse_id' => $firstItem->warehouse_id,
                'warehouse_name' => $firstItem->warehouse_name ?? 'Không có kho',
                'warehouse_code' => $firstItem->warehouse_code ?? 'N/A',

                // Danh sách sản phẩm trong đơn
                'items' => $orderItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_code' => $item->product_code,
                        'product_name' => $item->product_name,
                        'product_type' => $item->product_type,
                        'product_unit_code' => $item->product_unit_code,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'net_unit_price' => $item->net_unit_price,
                        'real_unit_price' => $item->real_unit_price,
                        'discount' => $item->discount,
                        'item_discount' => $item->item_discount,
                        'tax' => $item->tax,
                        'item_tax' => $item->item_tax,
                        'subtotal' => $item->subtotal,
                        'product_image' => $item->product_image,
                        'warehouse_id' => $item->warehouse_id,
                    ];
                })->values(),

                // Tổng kết đơn hàng
                'total_quantity' => $orderItems->sum('quantity'),
                'total_items' => $orderItems->count(),
            ];
        })->values();
    }

    // Method lấy danh sách đơn hàng (có filter)
    private function getOrders($customerId, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders as o')
            ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
            ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
            ->where('o.customer_id', $customerId)
            ->whereNotNull('o.app_code');

        // Apply date filter
        if ($startDate) {
            $query->whereDate('o.date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('o.date', '<=', $endDate);
        }

        // Apply payment status filter
        if ($paymentStatus === 'paid') {
            $query->where('o.payment_status', 'paid');
        } elseif ($paymentStatus === 'unpaid') {
            $query->where('o.payment_status', 'chuathanhtoan');
        }

        // Apply warehouse filter
        if ($warehouseId) {
            $query->where('o.warehouse_id', $warehouseId);
        }

        $rows = $query->select(
            // order
            'o.id as order_id',
            'o.date',
            'o.grand_total',
            'o.reference_no',
            'o.created_by',
            'o.sale_status',
            'o.paid',
            'o.payment_status',
            'o.warehouse_id',
            'w.name as warehouse_name',
            'w.code as warehouse_code',

            // item
            'oi.id as item_id',
            'oi.product_id',
            'oi.product_code',
            'oi.product_name',
            'oi.product_type',
            'oi.product_unit_code',
            'oi.quantity',
            'oi.unit_price',
            'oi.net_unit_price',
            'oi.real_unit_price',
            'oi.discount',
            'oi.item_discount',
            'oi.tax',
            'oi.item_tax',
            'oi.subtotal',
            'oi.product_image'
        )
            ->orderBy('o.date', 'desc')
            ->get();

        // Group theo đơn hàng
        return $rows
            ->groupBy('order_id')
            ->map(function ($orderItems, $orderId) {
                $first = $orderItems->first();

                return [
                    // ===== THÔNG TIN ĐƠN =====
                    'order_id' => $orderId,
                    'order_date' => $first->date,
                    'reference_no' => $first->reference_no,
                    'created_by' => $first->created_by,
                    'sale_status' => $first->sale_status,
                    'payment_status' => $first->payment_status,

                    // kho
                    'warehouse_id' => $first->warehouse_id,
                    'warehouse_name' => $first->warehouse_name ?? 'Không có kho',
                    'warehouse_code' => $first->warehouse_code ?? 'N/A',

                    // tiền
                    'grand_total' => $first->grand_total,
                    'paid' => $first->paid,
                    'debt' => $first->grand_total - $first->paid,

                    // ===== DANH SÁCH SẢN PHẨM =====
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
                            'net_unit_price' => $item->net_unit_price,
                            'real_unit_price' => $item->real_unit_price,
                            'discount' => $item->discount,
                            'item_discount' => $item->item_discount,
                            'tax' => $item->tax,
                            'item_tax' => $item->item_tax,
                            'subtotal' => $item->subtotal,
                            'product_image' => $item->product_image,
                        ];
                    })->values(),

                    // ===== TỔNG KẾT ĐƠN =====
                    'total_items' => $orderItems->count(),
                    'total_quantity' => $orderItems->sum('quantity'),
                ];
            })
            ->values();
    }

    /**
     * Lấy danh sách payment theo khách hàng (dùng cho report)
     */
    private function getCustomerPayments($customerId)
    {
        $items = DB::table('scodeweb_payments as pm')
            ->join('erp_orders as sale', 'pm.sale_id', '=', 'sale.id')
            ->where('sale.customer_id', $customerId)
            ->whereNotNull('sale.app_code')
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

        return $items;
    }



    /**
     * Export Excel - Tất cả các tab
     */
    public function exportExcel($id, Request $request)
    {
        try {
            $tab = $request->get('tab', 'theo-ngay');

            // Lấy thông tin khách hàng
            $customer = DB::table('customers')->where('id', $id)->first();
            $customerName = $customer ? $customer->name : 'khach-hang';

            // Chuẩn bị tên file
            $tabName = match ($tab) {
                'theo-ngay' => 'theo-ngay',
                'hoa-don' => 'hoa-don',
                'don-hang' => 'don-hang',
                'thanh-toan' => 'thanh-toan',
                default => 'bao-cao'
            };

            $date = now()->format('d-m-Y');
            $fileName = "{$tabName}-{$date}.xlsx";

            // Lấy date filter params
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $paymentStatus = $request->get('payment_status');
            $warehouseId = $request->get('warehouse_id');

            // Lấy tên kho nếu có filter
            $warehouseName = null;
            if ($warehouseId) {
                $warehouse = DB::table('warehouse')->where('id', $warehouseId)->first();
                $warehouseName = $warehouse ? $warehouse->name : null;
            }

            // Lấy data theo tab
            $data = match ($tab) {
                'theo-ngay' => [
                    'type' => 'theo-ngay',
                    'orders' => $this->getOrdersByDay($id, $startDate, $endDate, $paymentStatus, $warehouseId),
                    'totals' => $this->getTotalsFiltered($id, $startDate, $endDate, $paymentStatus, $warehouseId),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'paymentStatus' => $paymentStatus,
                    'warehouseId' => $warehouseId,
                    'warehouseName' => $warehouseName
                ],
                'hoa-don' => [
                    'type' => 'hoa-don',
                    'invoices' => $this->getDebtInvoices($id, $startDate, $endDate, $warehouseId),
                    'totals' => $this->getTotals($id),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'warehouseId' => $warehouseId,
                    'warehouseName' => $warehouseName
                ],
                'don-hang' => [
                    'type' => 'don-hang',
                    'orders' => $this->getOrders($id, $startDate, $endDate, $paymentStatus, $warehouseId),
                    'totals' => $this->getTotals($id),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'paymentStatus' => $paymentStatus,
                    'warehouseId' => $warehouseId,
                    'warehouseName' => $warehouseName
                ],
                'thanh-toan' => [
                    'type' => 'thanh-toan',
                    'payments' => $this->getCustomerPayments($id),
                    'totals' => $this->getTotals($id)
                ],
                default => null
            };

            if (!$data) {
                return back()->with('error', 'Tab không hợp lệ');
            }

            $data['customer'] = $customer;

            // Chọn class Export phù hợp
            $export = match ($tab) {
                'theo-ngay' => new CustomerReportByDayExport($data),
                'hoa-don' => new CustomerDebtInvoiceExport($data),
                'don-hang' => new CustomerOrdersExport($data),
                'thanh-toan' => new CustomerPaymentsExport($data),
                default => null
            };

            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            Log::error('Export Excel Error: ' . $e->getMessage());
            return back()->with('error', 'Không thể xuất Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export PDF - Tất cả các tab
     */
    public function exportPdf($id, Request $request)
    {
        try {
            $tab = $request->get('tab', 'theo-ngay');

            // Lấy thông tin khách hàng
            $customer = DB::table('customers')->where('id', $id)->first();

            // Chuẩn bị tên file
            $tabName = match ($tab) {
                'theo-ngay' => 'theo-ngay',
                'hoa-don' => 'hoa-don',
                'don-hang' => 'don-hang',
                default => 'bao-cao'
            };

            $date = now()->format('d-m-Y');
            $fileName = "{$tabName}-{$date}.pdf";

            // Lấy data theo tab
            $data = [
                'customer' => $customer,
                'totals' => $this->getTotals($id),
                'exportDate' => now()->format('d/m/Y H:i:s'),
                'exportBy' => 'Admin'
            ];

            if ($tab === 'theo-ngay') {
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                $paymentStatus = $request->get('payment_status');
                $warehouseId = $request->get('warehouse_id');

                // Lấy tên kho nếu có filter
                $warehouseName = null;
                if ($warehouseId) {
                    $warehouse = DB::table('warehouse')->where('id', $warehouseId)->first();
                    $warehouseName = $warehouse ? $warehouse->name : null;
                }

                $data['orders'] = $this->getOrdersByDay($id, $startDate, $endDate, $paymentStatus, $warehouseId);
                $data['totals'] = $this->getTotalsFiltered($id, $startDate, $endDate, $paymentStatus, $warehouseId);
                $data['startDate'] = $startDate;
                $data['endDate'] = $endDate;
                $data['paymentStatus'] = $paymentStatus;
                $data['warehouseId'] = $warehouseId;
                $data['warehouseName'] = $warehouseName;
                $view = 'admin.customer.pdf.theo-ngay';
            } elseif ($tab === 'hoa-don') {
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                $warehouseId = $request->get('warehouse_id');

                // Lấy tên kho nếu có filter
                $warehouseName = null;
                if ($warehouseId) {
                    $warehouse = DB::table('warehouse')->where('id', $warehouseId)->first();
                    $warehouseName = $warehouse ? $warehouse->name : null;
                }

                $data['invoices'] = $this->getDebtInvoices($id, $startDate, $endDate, $warehouseId);
                $data['startDate'] = $startDate;
                $data['endDate'] = $endDate;
                $data['warehouseId'] = $warehouseId;
                $data['warehouseName'] = $warehouseName;
                $view = 'admin.customer.pdf.hoa-don';
            } elseif ($tab === 'don-hang') {
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                $paymentStatus = $request->get('payment_status');
                $warehouseId = $request->get('warehouse_id');

                // Lấy tên kho nếu có filter
                $warehouseName = null;
                if ($warehouseId) {
                    $warehouse = DB::table('warehouse')->where('id', $warehouseId)->first();
                    $warehouseName = $warehouse ? $warehouse->name : null;
                }

                $data['orders'] = $this->getOrders($id, $startDate, $endDate, $paymentStatus, $warehouseId);
                $data['startDate'] = $startDate;
                $data['endDate'] = $endDate;
                $data['paymentStatus'] = $paymentStatus;
                $data['warehouseId'] = $warehouseId;
                $data['warehouseName'] = $warehouseName;
                $view = 'admin.customer.pdf.don-hang';
            } elseif ($tab === 'thanh-toan') {
                $data['payments'] = $this->getCustomerPayments($id);
                $view = 'admin.customer.pdf.thanh-toan';
            } else {
                return back()->with('error', 'Tab không hợp lệ');
            }

            $pdf = Pdf::loadView($view, $data)
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans'
                ]);

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            Log::error('Export PDF Error: ' . $e->getMessage());
            return back()->with('error', 'Không thể xuất PDF: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Lấy tổng số liệu
     */
    private function getTotals($customerId)
    {
        $totalAmount = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereNotNull('app_code')
            ->sum('grand_total');

        $totalPaid = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereNotNull('app_code')
            ->where('payment_status', 'dathanhtoan')
            ->sum('grand_total');

        $totalDebt = $totalAmount - $totalPaid;

        $totalOrders = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->whereNotNull('app_code')
            ->count();

        return [
            'totalAmount' => $totalAmount,
            'totalPaid' => $totalPaid,
            'totalDebt' => $totalDebt,
            'totalOrders' => $totalOrders
        ];
    }

    /**
     * Helper: Lấy tổng số liệu có lọc theo ngày, trạng thái thanh toán và kho
     */
    private function getTotalsFiltered($customerId, $startDate = null, $endDate = null, $paymentStatus = null, $warehouseId = null)
    {
        $query = DB::table('erp_orders')->where('customer_id', $customerId)->whereNotNull('app_code');

        if ($startDate) {
            $query->whereDate('date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('date', '<=', $endDate);
        }

        // Apply payment status filter
        if ($paymentStatus === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($paymentStatus === 'unpaid') {
            $query->where('payment_status', '!=', 'paid');
        }

        // Apply warehouse filter
        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        $totalAmount = (clone $query)->sum('grand_total');

        $totalPaid = (clone $query)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $totalDebt = $totalAmount - $totalPaid;

        $totalOrders = (clone $query)->count();

        return [
            'totalAmount' => $totalAmount,
            'totalPaid' => $totalPaid,
            'totalDebt' => $totalDebt,
            'totalOrders' => $totalOrders
        ];
    }


    /**
     * Lấy lịch sử đơn hàng của khách hàng
     */
    public function historyOrders($customerId)
    {
        try {
            // Lấy thông tin khách hàng
            $customer = DB::table('customers')->where('id', $customerId)->first();

            if (!$customer) {
                return response()->json(['error' => 'Khách hàng không tồn tại'], 404);
            }

            // Lấy danh sách sản phẩm từ các đơn hàng - mỗi dòng là 1 sản phẩm
            $items = DB::table('erp_order_items as oi')
                ->join('erp_orders as o', 'oi.erp_order_id', '=', 'o.id')
                ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
                ->where('o.customer_id', $customerId)
                ->whereNotNull('o.app_code')
                ->select(
                    // Thông tin đơn hàng
                    'o.id as order_id',
                    'o.date',
                    'o.reference_no',
                    'o.grand_total',

                    // Thông tin kho
                    'w.name as warehouse_name',

                    // Thông tin sản phẩm
                    'oi.product_name',
                    'oi.quantity',
                    'oi.unit_price',
                    'oi.discount',
                    'oi.subtotal'
                )
                ->orderBy('o.date', 'desc')
                ->orderBy('o.id', 'desc')
                ->get();


            return response()->json([
                'success' => true,
                'data' => $items
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching order history: ' . $e->getMessage());
            return response()->json([
                'error' => 'Không thể tải lịch sử đơn hàng',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
