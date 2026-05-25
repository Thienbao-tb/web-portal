<?php

namespace App\Http\Controllers\API\Orders;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\FuncCall;

class OrderApiController extends Controller
{
    public function orders_list(Request $request)
    {
        try {
            $customerId = Auth::user()->id_customer;

            // Validate query params
            $request->validate([
                'tab' => 'required|string|in:all,temp,new,processing,delivering,completed,failed',
                'per_page' => 'nullable|integer|min:3|max:100'
            ]);

            $tab = $request->query('tab');
            $perPage = $request->query('per_page', 15);

            // Xử lý theo từng tab
            switch ($tab) {
                case 'all':
                    return $this->getAllOrders($customerId, $perPage);

                case 'temp':
                    return $this->getCustomerOrders($customerId, 'pending', $perPage);

                case 'new':
                    return $this->getNewOrders($customerId, $perPage);

                case 'processing':
                    return $this->getErpOrders($customerId, 'pending', $perPage);

                case 'delivering':
                    return $this->getErpOrders($customerId, 'delivering', $perPage);

                case 'completed':
                    return $this->getErpOrders($customerId, 'completed', $perPage);

                case 'failed':
                    return $this->getErpOrders($customerId, 'delivery_failed', $perPage);

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Tab không hợp lệ'
                    ], 400);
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
                'message' => 'Có lỗi xảy ra khi lấy danh sách đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    protected function getAllOrders($customerId, $perPage)
    {
        // Lấy customer orders: pending hoặc completed nhưng erp_reference_no
        // chưa khớp với bất kỳ app_code nào trong erp_orders
        $customerOrders = DB::table('customer_orders')
            ->where('customer_id', $customerId)
            ->where(function ($query) {
                $query->where('sync_status', 'pending')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('sync_status', 'completed')
                            ->whereNotExists(function ($q) {
                                $q->select(DB::raw(1))
                                    ->from('erp_orders')
                                    ->whereColumn('erp_orders.app_code', 'customer_orders.erp_reference_no')
                                    ->whereNotNull('customer_orders.erp_reference_no');
                            });
                    });
            })
            ->select('*', DB::raw("'customer' as order_type"), 'created_at as order_date')
            ->get();

        // Lấy ERP orders có app_code khác NULL
        $erpOrders = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            // ->whereNotNull('app_code')
            ->select('*', DB::raw("'erp' as order_type"), 'date as order_date')
            ->get();

        // Gộp và sắp xếp theo thời gian
        $allOrders = $customerOrders->concat($erpOrders)
            ->sortByDesc('order_date')
            ->values();

        // Phân trang thủ công
        $currentPage = request()->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedOrders = $allOrders->slice($offset, $perPage);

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
                    $order->items = $customerItems->get($order->id, collect())->values();
                }
            }
        }

        // Load items, promotions, gifts cho ERP orders
        $erpOrderIds = $paginatedOrders
            ->where('order_type', 'erp')
            ->pluck('id')
            ->toArray();

        $erpItems = collect();
        $promotionsGrouped = collect();

        if (!empty($erpOrderIds)) {
            // Load ERP items
            $erpItems = DB::table('erp_order_items')
                ->whereIn('erp_order_id', $erpOrderIds)
                ->get()
                ->groupBy('erp_order_id');

            // Load promotions
            $promotions = DB::table('erp_order_promotions')
                ->whereIn('erp_order_id', $erpOrderIds)
                ->get();

            // Load gifts
            $gifts = collect();
            if ($promotions->isNotEmpty()) {
                $promotionIds = $promotions->pluck('id')->toArray();

                $gifts = DB::table('erp_promotion_gifts')
                    ->whereIn('erp_order_promotion_id', $promotionIds)
                    ->get()
                    ->groupBy('erp_order_promotion_id');
            }

            // Group promotions
            $promotionsGrouped = $promotions
                ->groupBy('erp_order_id')
                ->map(function ($promotionList) use ($gifts) {
                    return $promotionList->map(function ($promotion) use ($gifts) {
                        return [
                            'id' => $promotion->id,
                            'erp_order_id' => $promotion->erp_order_id,
                            'promotion_id' => $promotion->promotion_id,
                            'promotion_code' => $promotion->promotion_code,
                            'promotion_name' => $promotion->promotion_name,
                            'promotion_type' => $promotion->promotion_type,
                            'promotion_type_label' => $promotion->promotion_type_label,
                            'promotion_mode' => $promotion->promotion_mode,
                            'is_stackable' => (bool) $promotion->is_stackable,
                            'discount_percent' => $promotion->discount_percent,
                            'discount_amount' => $promotion->discount_amount,
                            'discount_total' => $promotion->discount_total,
                            'created_at' => $promotion->created_at,
                            'gifts' => ($gifts[$promotion->id] ?? collect())->map(function ($gift) {
                                return [
                                    'id' => $gift->id,
                                    'erp_order_promotion_id' => $gift->erp_order_promotion_id,
                                    'product_id' => $gift->product_id,
                                    'product_code' => $gift->product_code,
                                    'product_name' => $gift->product_name,
                                    'quantity' => $gift->quantity,
                                    'created_at' => $gift->created_at,
                                ];
                            })->values(),
                        ];
                    })->values();
                });
        }

        // Format orders
        $formattedOrders = $paginatedOrders->map(function ($order) use ($erpItems, $promotionsGrouped) {
            if ($order->order_type === 'erp') {
                return $this->formatOrderDB(
                    $order,
                    $erpItems->get($order->id, collect()),
                    $promotionsGrouped->get($order->id, collect())
                );
            }

            // Format customer order
            return [
                'id' => $order->id,
                'order_type' => 'customer',
                'sync_status' => $order->sync_status,
                'erp_order_id' => $order->erp_order_id,
                'erp_reference_no' => $order->erp_reference_no,
                'scheduled_sync_at' => $order->scheduled_sync_at,
                'synced_at' => $order->synced_at,
                'created_at' => $order->created_at,
                'items' => $order->items ?? collect(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $formattedOrders->values(),
                'pagination' => [
                    'current_page' => $currentPage,
                    'total' => $allOrders->count(),
                    'per_page' => $perPage,
                    'last_page' => ceil($allOrders->count() / $perPage),
                    'from' => $offset + 1,
                    'to' => min($offset + $perPage, $allOrders->count()),
                ]
            ]
        ], 200);
    }

    protected function getNewOrders($customerId, $perPage)
    {
        // Lấy các đơn hàng trong customer_orders có sync_status = 'completed'
        // mà erp_reference_no không trùng với bất kỳ app_code nào trong erp_orders
        $query = DB::table('customer_orders')
            ->where('customer_id', $customerId)
            ->where('sync_status', 'completed')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('erp_orders')
                    ->whereColumn('erp_orders.app_code', 'customer_orders.erp_reference_no')
                    ->whereNotNull('customer_orders.erp_reference_no');
            });

        $orders = $query
            ->orderByDesc('created_at')
            ->paginate($perPage);

        // Load items
        if ($orders->isNotEmpty()) {
            $orderIds = collect($orders->items())->pluck('id')->toArray();

            $items = DB::table('customer_order_items')
                ->whereIn('customer_order_id', $orderIds)
                ->get()
                ->groupBy('customer_order_id');

            foreach ($orders->items() as $order) {
                $order->items = $items->get($order->id, collect())->values();
                $order->order_type = 'customer';
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách đơn mới thành công',
            'data' => [
                'orders' => $orders->items(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'total' => $orders->total(),
                    'per_page' => $orders->perPage(),
                    'last_page' => $orders->lastPage(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem(),
                ]
            ]
        ], 200);
    }

    protected function getCustomerOrders($customerId, $syncStatus, $perPage)
    {
        // Chỉ dùng cho tab "temp" (pending)
        $query = DB::table('customer_orders')
            ->where('customer_id', $customerId)
            ->where('sync_status', $syncStatus);

        $orders = $query
            ->orderByDesc('created_at')
            ->paginate($perPage);

        // Load items
        if ($orders->isNotEmpty()) {
            $orderIds = collect($orders->items())->pluck('id')->toArray();

            $items = DB::table('customer_order_items')
                ->whereIn('customer_order_id', $orderIds)
                ->get()
                ->groupBy('customer_order_id');

            foreach ($orders->items() as $order) {
                $order->items = $items->get($order->id, collect())->values();
                $order->order_type = 'customer';
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách đơn hàng thành công',
            'data' => [
                'orders' => $orders->items(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'total' => $orders->total(),
                    'per_page' => $orders->perPage(),
                    'last_page' => $orders->lastPage(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem(),
                ]
            ]
        ], 200);
    }

    protected function getErpOrders($customerId, $saleStatus, $perPage)
    {
        $query = DB::table('erp_orders')
            ->where('customer_id', $customerId)
            ->where('sale_status', $saleStatus);

        $orders = $query
            ->orderByDesc('date')
            ->paginate($perPage);

        if ($orders->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'orders' => [],
                    'pagination' => [
                        'current_page' => 1,
                        'total' => 0,
                        'per_page' => $perPage,
                        'last_page' => 1,
                        'from' => null,
                        'to' => null,
                    ]
                ]
            ]);
        }

        $orderIds = collect($orders->items())->pluck('id')->toArray();

        // Load tất cả items
        $allItems = DB::table('erp_order_items')
            ->whereIn('erp_order_id', $orderIds)
            ->get()
            ->groupBy('erp_order_id');

        // Load promotions
        $promotions = DB::table('erp_order_promotions')
            ->whereIn('erp_order_id', $orderIds)
            ->get();

        // Load gifts từ bảng erp_promotion_gifts
        $promotionGifts = collect();
        if ($promotions->isNotEmpty()) {
            $promotionIds = $promotions->pluck('id')->toArray();
            $promotionGifts = DB::table('erp_promotion_gifts')
                ->whereIn('erp_order_promotion_id', $promotionIds)
                ->get();
        }

        // Format orders với cấu trúc mới
        $formattedOrders = collect($orders->items())->map(function ($order) use ($allItems, $promotions, $promotionGifts) {
            $orderItems = $allItems->get($order->id, collect());

            // Phân loại sản phẩm: gift_id = 0 là sản phẩm mua, gift_id != 0 là quà tặng
            $purchasedItems = $orderItems->where('gift_id', 0);
            $giftItems = $orderItems->where('gift_id', '!=', 0);

            // Lấy tất cả promotions của đơn này
            $allOrderPromotions = $promotions->where('erp_order_id', $order->id);

            // Phân loại promotions theo type
            // 1. Product promotions (promotion_type = 'product') - gắn với từng sản phẩm
            $productPromotions = $allOrderPromotions->where('promotion_type', 'product');
            // 2. Batch date promotions (promotion_type = 'batch_date') - gắn với từng sản phẩm
            $batchDatePromotions = $allOrderPromotions->where('promotion_type', 'batch_date');
            // 3. Order/Total promotions (promotion_type = 'total') - áp dụng cho cả hóa đơn
            $totalPromotions = $allOrderPromotions->where('promotion_type', 'total');

            // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
            $formattedPurchasedItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
                // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
                $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                });

                // Tìm các khuyến mãi theo lô date áp dụng cho item này
                $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                });

                // Format khuyến mãi với quà tặng
                $formattedPromotions = $itemPromotions->map(function ($promotion) use ($promotionGifts) {
                    // Tìm quà tặng của khuyến mãi này (dựa vào erp_order_promotion_id)
                    $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                    return [
                        'id' => $promotion->id,
                        'promotion_id' => $promotion->promotion_id,
                        'promotion_code' => $promotion->promotion_code,
                        'promotion_name' => $promotion->promotion_name,
                        'promotion_type' => $promotion->promotion_type,
                        'promotion_type_label' => $promotion->promotion_type_label,
                        'is_stackable' => (bool) $promotion->is_stackable,
                        'discount_percent' => (float) $promotion->discount_percent,
                        'discount_amount' => (float) $promotion->discount_amount,
                        'discount_total' => (float) $promotion->discount_total,
                        'discount_text' => $promotion->discount_text,
                        'summary_text' => $promotion->summary_text,
                        // Quà tặng khi mua sản phẩm này
                        'gifts' => $gifts->map(function ($gift) {
                            return [
                                'id' => $gift->id,
                                'product_id' => $gift->product_id,
                                'product_code' => $gift->product_code,
                                'product_name' => $gift->product_name,
                                'quantity' => (float) $gift->quantity,
                                'is_gift' => (bool) $gift->is_gift,
                            ];
                        })->values()->toArray(),
                    ];
                })->values();

                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_code' => $item->product_code,
                    'product_name' => $item->product_name,
                    'product_unit_code' => $item->product_unit_code,
                    'quantity' => (float) $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'real_unit_price' => (float) $item->real_unit_price,
                    'item_discount' => (float) $item->item_discount,
                    'item_tax' => (float) $item->item_tax,
                    'subtotal' => (float) $item->subtotal,
                    'product_image' => $item->product_image,
                    // Khuyến mãi theo sản phẩm (promotion_type = 'product')
                    'promotions' => $formattedPromotions->toArray(),
                    // Khuyến mãi theo lô date (promotion_type = 'batch_date')
                    'batch_date_promotions' => $batchDateItemPromotions->map(function ($promotion) use ($promotionGifts) {
                        $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);
                        return [
                            'id' => $promotion->id,
                            'promotion_id' => $promotion->promotion_id,
                            'promotion_code' => $promotion->promotion_code,
                            'promotion_name' => $promotion->promotion_name,
                            'promotion_type' => $promotion->promotion_type,
                            'promotion_type_label' => $promotion->promotion_type_label ?? 'Khuyến mãi lô date',
                            'is_stackable' => (bool) $promotion->is_stackable,
                            'discount_percent' => (float) $promotion->discount_percent,
                            'discount_amount' => (float) $promotion->discount_amount,
                            'discount_total' => (float) $promotion->discount_total,
                            'discount_text' => $promotion->discount_text,
                            'summary_text' => $promotion->summary_text,
                            'gifts' => $gifts->map(function ($gift) {
                                return [
                                    'id' => $gift->id,
                                    'product_id' => $gift->product_id,
                                    'product_code' => $gift->product_code,
                                    'product_name' => $gift->product_name,
                                    'quantity' => (float) $gift->quantity,
                                    'is_gift' => (bool) $gift->is_gift,
                                ];
                            })->values()->toArray(),
                        ];
                    })->values()->toArray(),
                ];
            })->values();

            // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
            $formattedOrderPromotions = $totalPromotions->map(function ($promotion) use ($promotionGifts) {
                // Tìm quà tặng của khuyến mãi hóa đơn (applied_sale_item_id = NULL)
                $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                return [
                    'id' => $promotion->id,
                    'promotion_id' => $promotion->promotion_id,
                    'promotion_code' => $promotion->promotion_code,
                    'promotion_name' => $promotion->promotion_name,
                    'promotion_type' => $promotion->promotion_type,
                    'promotion_type_label' => $promotion->promotion_type_label,
                    'is_stackable' => (bool) $promotion->is_stackable,
                    'discount_percent' => (float) $promotion->discount_percent,
                    'discount_amount' => (float) $promotion->discount_amount,
                    'discount_total' => (float) $promotion->discount_total,
                    'discount_text' => $promotion->discount_text,
                    'summary_text' => $promotion->summary_text,
                    'base_total' => (float) $promotion->base_total,
                    'total_percent' => (float) $promotion->total_percent,
                    // Quà tặng theo hóa đơn
                    'gifts' => $gifts->map(function ($gift) {
                        return [
                            'id' => $gift->id,
                            'product_id' => $gift->product_id,
                            'product_code' => $gift->product_code,
                            'product_name' => $gift->product_name,
                            'quantity' => (float) $gift->quantity,
                            'is_gift' => (bool) $gift->is_gift,
                        ];
                    })->values()->toArray(),
                ];
            })->values();

            // Format sản phẩm quà tặng (từ erp_order_items có gift_id != 0)
            // Gộp các quà tặng giống nhau theo product_id
            $groupedGiftItems = $giftItems->groupBy('product_id')->map(function ($items) {
                $firstItem = $items->first();
                $totalQuantity = $items->sum('quantity');

                return [
                    'product_id' => $firstItem->product_id,
                    'product_code' => $firstItem->product_code,
                    'product_name' => $firstItem->product_name,
                    'product_unit_code' => $firstItem->product_unit_code,
                    'quantity' => (float) $totalQuantity,
                    'is_gift' => true,
                    'product_image' => $firstItem->product_image,
                ];
            })->values();

            // Tính tổng chiết khấu từ khuyến mãi sản phẩm
            $totalProductDiscount = $productPromotions->sum('discount_total');
            // Tính tổng chiết khấu từ khuyến mãi lô date
            $totalBatchDateDiscount = $batchDatePromotions->sum('discount_total');
            // Tính tổng chiết khấu từ khuyến mãi hóa đơn
            $totalOrderDiscount = $totalPromotions->sum('discount_total');

            // Format thông tin đơn hàng
            return [
                'id' => $order->id,
                'order_type' => 'erp',
                'reference_no' => $order->reference_no,
                'date' => $order->date,
                'customer_name' => $order->customer_name,
                'customer_address' => $order->customer_address,
                'customer_phone' => $order->customer_phone,
                'sales_name' => $order->sales_name,
                'warehouse_name' => $order->warehouse_name,
                'warehouse_code' => $order->warehouse_code,
                'total' => (float) $order->total,
                'total_discount' => (float) $order->total_discount,
                'total_tax' => (float) $order->total_tax,
                'grand_total' => (float) $order->grand_total,
                'paid' => (float) $order->paid,
                'sale_status' => $order->sale_status,
                'delivery_status_text' => $order->delivery_status_text,
                'payment_status' => $order->payment_status,
                'total_items' => $order->total_items,
                'synced_at' => $order->synced_at,
                'created_at' => $order->created_at,

                // Thống kê
                'total_purchased_items' => $purchasedItems->count(),
                'total_gift_items' => $groupedGiftItems->count(),
                'total_product_discount' => (float) $totalProductDiscount,
                'total_batch_date_discount' => (float) $totalBatchDateDiscount,
                'total_order_discount' => (float) $totalOrderDiscount,
                'has_product_promotions' => $productPromotions->isNotEmpty(),
                'has_batch_date_promotions' => $batchDatePromotions->isNotEmpty(),
                'has_order_promotions' => $totalPromotions->isNotEmpty(),

                // Sản phẩm mua (kèm khuyến mãi theo sản phẩm)
                'purchased_items' => $formattedPurchasedItems->toArray(),

                // Khuyến mãi theo hóa đơn (promotion_type = 'total')
                'order_promotions' => $formattedOrderPromotions->toArray(),

                // Tất cả quà tặng (từ erp_order_items có gift_id != 0) - đã gộp theo product_id
                'gift_items' => $groupedGiftItems->toArray(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $formattedOrders->values(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'total' => $orders->total(),
                    'per_page' => $orders->perPage(),
                    'last_page' => $orders->lastPage(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem(),
                ]
            ]
        ]);
    }

    protected function formatOrderDB($order, $items, $promotions): array
    {
        return [
            'id' => $order->id,
            'customer_order_id' => $order->customer_order_id,
            'date' => $order->date,
            'reference_no' => $order->reference_no,
            'customer_id' => $order->customer_id,
            'customer_name' => $order->customer_name,
            'customer_address' => $order->customer_address,
            'customer_phone' => $order->customer_phone,
            'customer_email' => $order->customer_email,
            'sales_name' => $order->sales_name,
            'sales_phone' => $order->sales_phone,
            'dieu_phoi_name' => $order->dieu_phoi_name,
            'biller_id' => $order->biller_id,
            'biller_name' => $order->biller_name,
            'warehouse_id' => $order->warehouse_id,
            'warehouse_name' => $order->warehouse_name,
            'warehouse_code' => $order->warehouse_code,
            'note' => $order->note,
            'staff_note' => $order->staff_note,
            'total' => $order->total,
            'product_discount' => $order->product_discount,
            'order_discount' => $order->order_discount,
            'total_discount' => $order->total_discount,
            'product_tax' => $order->product_tax,
            'order_tax' => $order->order_tax,
            'total_tax' => $order->total_tax,
            'shipping' => $order->shipping,
            'grand_total' => $order->grand_total,
            'paid' => $order->paid,
            'sale_status' => $order->sale_status,
            'delivery_status' => $order->delivery_status,
            'delivery_status_text' => $order->delivery_status_text,
            'payment_status' => $order->payment_status,
            'total_items' => $order->total_items,
            'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
            'phieu_xuat_api_code' => $order->phieu_xuat_api_code,
            'vat_no' => $order->vat_no,
            'invoice_status' => $order->invoice_status,
            'created_by' => $order->created_by,
            'updated_by' => $order->updated_by,
            'synced_at' => $order->synced_at,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
            'items' => $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'erp_order_id' => $item->erp_order_id,
                    'product_id' => $item->product_id,
                    'product_code' => $item->product_code,
                    'product_name' => $item->product_name,
                    'product_type' => $item->product_type,
                    'net_unit_price' => $item->net_unit_price,
                    'unit_price' => $item->unit_price,
                    'real_unit_price' => $item->real_unit_price,
                    'quantity' => $item->quantity,
                    'tax_rate_id' => $item->tax_rate_id,
                    'tax' => $item->tax,
                    'item_tax' => $item->item_tax,
                    'discount' => $item->discount,
                    'item_discount' => $item->item_discount,
                    'subtotal' => $item->subtotal,
                    'product_unit_id' => $item->product_unit_id,
                    'product_unit_code' => $item->product_unit_code,
                    'unit_quantity' => $item->unit_quantity,
                    'gift_id' => $item->gift_id,
                    'promotion_id' => $item->promotion_id,
                    'promotion_product' => (bool) $item->promotion_product,
                    'batch_promotion_id' => $item->batch_promotion_id,
                    'batch_promotion_code' => $item->batch_promotion_code,
                    'batch_promotion_name' => $item->batch_promotion_name,
                    'batch_promotion_tier' => $item->batch_promotion_tier,
                    'batch_promotion_percent' => $item->batch_promotion_percent,
                    'batch_promotion_amount' => $item->batch_promotion_amount,
                    'is_batch_gift' => (bool) $item->is_batch_gift,
                    'warehouse_id' => $item->warehouse_id,
                    'product_image' => $item->product_image,
                ];
            })->values(),
            'promotions' => $promotions->values(),
            'is_synced' => !is_null($order->synced_at),
        ];
    }

    public function order_detail(Request $request)
    {
        try {
            $customerId = Auth::user()->id_customer;

            // Validate params
            $request->validate([
                'order_type' => 'required|string|in:customer,erp',
                'id' => 'required|integer'
            ]);

            $orderType = $request->query('order_type');
            $orderId = $request->query('id');

            if ($orderType === 'customer') {
                return $this->getCustomerOrderDetail($customerId, $orderId);
            } else {
                return $this->getErpOrderDetail($customerId, $orderId);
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
                'message' => 'Có lỗi xảy ra khi lấy chi tiết đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    protected function getCustomerOrderDetail($customerId, $orderId)
    {
        // Lấy thông tin đơn hàng
        $order = DB::table('customer_orders')
            ->where('id', $orderId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Lấy items
        $items = DB::table('customer_order_items')
            ->where('customer_order_id', $orderId)
            ->get();

        // Format response giống như màn hình list đang expect
        $formattedOrder = [
            'id' => (string)$order->id,
            'order_type' => 'customer',
            'status' => $order->sync_status === 'pending' ? 'draft' : 'new',
            'date' => $this->formatDateTime($order->created_at),
            'total' => $items->reduce(function ($sum, $item) {
                return $sum + (floatval($item->quantity) * floatval($item->unit_price));
            }, 0),
            'itemCount' => $items->count(),
            'items' => $items->map(function ($item) {
                return [
                    'name' => $item->product_name,
                    'quantity' => floatval($item->quantity),
                    'price' => floatval($item->unit_price),
                ];
            })->values(),
            'scheduledSyncAt' => $order->scheduled_sync_at,
            'canEdit' => $order->sync_status === 'pending' &&
                ($order->scheduled_sync_at ? strtotime($order->scheduled_sync_at) > time() : false),
            'rawData' => [
                'id' => $order->id,
                'sync_status' => $order->sync_status,
                'erp_order_id' => $order->erp_order_id,
                'scheduled_sync_at' => $order->scheduled_sync_at,
                'synced_at' => $order->synced_at,
                'created_at' => $order->created_at,
                'order_type' => 'customer',
                'items' => $items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'customer_order_id' => $item->customer_order_id,
                        'product_id' => $item->product_id,
                        'product_code' => $item->product_code,
                        'product_name' => $item->product_name,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'product_unit_code' => $item->product_unit_code,
                    ];
                })->values(),
            ],
            'reference_no' => $order->erp_reference_no ?? $order->reference_no ?? $order->id,
            'erp_reference_no' => $order->erp_reference_no ?? $order->reference_no ?? $order->id,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết đơn hàng thành công',
            'data' => $formattedOrder
        ], 200);
    }

    protected function getErpOrderDetail($customerId, $orderId)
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
        $promotions = DB::table('erp_order_promotions')
            ->where('erp_order_id', $orderId)
            ->get();

        // Phân loại promotions theo type
        $productPromotions = $promotions->where('promotion_type', 'product');
        $batchDatePromotions = $promotions->where('promotion_type', 'batch_date');
        $totalPromotions = $promotions->where('promotion_type', 'total');

        // Lấy gifts từ bảng erp_promotion_gifts
        $promotionGifts = collect();
        if ($promotions->isNotEmpty()) {
            $promotionIds = $promotions->pluck('id')->toArray();
            $promotionGifts = DB::table('erp_promotion_gifts')
                ->whereIn('erp_order_promotion_id', $promotionIds)
                ->get();
        }

        // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
        $formattedPurchasedItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
            // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
            $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            });

            // Tìm các khuyến mãi theo lô date áp dụng cho item này
            $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                return $promo->sale_item_id == $item->id;
            });

            // Format khuyến mãi theo sản phẩm với quà tặng
            $formattedPromotions = $itemPromotions->map(function ($promotion) use ($promotionGifts) {
                // Tìm quà tặng của khuyến mãi này
                $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                return [
                    'id' => $promotion->id,
                    'promotion_id' => $promotion->promotion_id,
                    'promotion_code' => $promotion->promotion_code,
                    'promotion_name' => $promotion->promotion_name,
                    'promotion_type' => $promotion->promotion_type,
                    'promotion_type_label' => $promotion->promotion_type_label,
                    'is_stackable' => (bool) $promotion->is_stackable,
                    'discount_percent' => (float) $promotion->discount_percent,
                    'discount_amount' => (float) $promotion->discount_amount,
                    'discount_total' => (float) $promotion->discount_total,
                    'discount_text' => $promotion->discount_text,
                    'summary_text' => $promotion->summary_text,
                    'gifts' => $gifts->map(function ($gift) {
                        return [
                            'id' => $gift->id,
                            'product_id' => $gift->product_id,
                            'product_code' => $gift->product_code,
                            'product_name' => $gift->product_name,
                            'quantity' => (float) $gift->quantity,
                            'is_gift' => (bool) $gift->is_gift,
                        ];
                    })->values()->toArray(),
                ];
            })->values();

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_code' => $item->product_code,
                'product_name' => $item->product_name,
                'product_unit_code' => $item->product_unit_code,
                'quantity' => (float) $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'real_unit_price' => (float) $item->real_unit_price,
                'item_discount' => (float) $item->item_discount,
                'item_tax' => (float) $item->item_tax,
                'subtotal' => (float) $item->subtotal,
                'product_image' => $item->product_image,
                'promotions' => $formattedPromotions->toArray(),
                'batch_date_promotions' => $batchDateItemPromotions->map(function ($promotion) use ($promotionGifts) {
                    $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);
                    return [
                        'id' => $promotion->id,
                        'promotion_id' => $promotion->promotion_id,
                        'promotion_code' => $promotion->promotion_code,
                        'promotion_name' => $promotion->promotion_name,
                        'promotion_type' => $promotion->promotion_type,
                        'promotion_type_label' => $promotion->promotion_type_label ?? 'Khuyến mãi lô date',
                        'is_stackable' => (bool) $promotion->is_stackable,
                        'discount_percent' => (float) $promotion->discount_percent,
                        'discount_amount' => (float) $promotion->discount_amount,
                        'discount_total' => (float) $promotion->discount_total,
                        'discount_text' => $promotion->discount_text,
                        'summary_text' => $promotion->summary_text,
                        'gifts' => $gifts->map(function ($gift) {
                            return [
                                'id' => $gift->id,
                                'product_id' => $gift->product_id,
                                'product_code' => $gift->product_code,
                                'product_name' => $gift->product_name,
                                'quantity' => (float) $gift->quantity,
                                'is_gift' => (bool) $gift->is_gift,
                            ];
                        })->values()->toArray(),
                    ];
                })->values()->toArray(),
            ];
        })->values();

        // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
        $formattedOrderPromotions = $totalPromotions->map(function ($promotion) use ($promotionGifts) {
            // Tìm quà tặng của khuyến mãi hóa đơn
            $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

            return [
                'id' => $promotion->id,
                'promotion_id' => $promotion->promotion_id,
                'promotion_code' => $promotion->promotion_code,
                'promotion_name' => $promotion->promotion_name,
                'promotion_type' => $promotion->promotion_type,
                'promotion_type_label' => $promotion->promotion_type_label,
                'is_stackable' => (bool) $promotion->is_stackable,
                'discount_percent' => (float) $promotion->discount_percent,
                'discount_amount' => (float) $promotion->discount_amount,
                'discount_total' => (float) $promotion->discount_total,
                'discount_text' => $promotion->discount_text,
                'summary_text' => $promotion->summary_text,
                'base_total' => (float) $promotion->base_total,
                'total_percent' => (float) $promotion->total_percent,
                'gifts' => $gifts->map(function ($gift) {
                    return [
                        'id' => $gift->id,
                        'product_id' => $gift->product_id,
                        'product_code' => $gift->product_code,
                        'product_name' => $gift->product_name,
                        'quantity' => (float) $gift->quantity,
                        'is_gift' => (bool) $gift->is_gift,
                    ];
                })->values()->toArray(),
            ];
        })->values();

        // Format sản phẩm quà tặng - Gộp theo product_id
        $groupedGiftItems = $giftItems->groupBy('product_id')->map(function ($items) {
            $firstItem = $items->first();
            $totalQuantity = $items->sum('quantity');

            return [
                'product_id' => $firstItem->product_id,
                'product_code' => $firstItem->product_code,
                'product_name' => $firstItem->product_name,
                'product_unit_code' => $firstItem->product_unit_code,
                'quantity' => (float) $totalQuantity,
                'is_gift' => true,
                'product_image' => $firstItem->product_image,
            ];
        })->values();

        // Tính tổng chiết khấu
        $totalProductDiscount = $productPromotions->sum('discount_total');
        $totalBatchDateDiscount = $batchDatePromotions->sum('discount_total');
        $totalOrderDiscount = $totalPromotions->sum('discount_total');

        // Format thông tin đơn hàng
        $formattedOrder = [
            'id' => $order->id,
            'order_type' => 'erp',
            'reference_no' => $order->reference_no,
            'date' => $order->date,
            'customer_id' => $order->customer_id,
            'customer_name' => $order->customer_name,
            'customer_address' => $order->customer_address,
            'customer_phone' => $order->customer_phone,
            'customer_email' => $order->customer_email,
            'sales_name' => $order->sales_name,
            'sales_phone' => $order->sales_phone,
            'dieu_phoi_name' => $order->dieu_phoi_name,
            'biller_id' => $order->biller_id,
            'biller_name' => $order->biller_name,
            'warehouse_id' => $order->warehouse_id,
            'warehouse_name' => $order->warehouse_name,
            'warehouse_code' => $order->warehouse_code,
            'note' => $order->note,
            'staff_note' => $order->staff_note,
            'total' => (float) $order->total,
            'product_discount' => (float) $order->product_discount,
            'order_discount' => (float) $order->order_discount,
            'total_discount' => (float) $order->total_discount,
            'product_tax' => (float) $order->product_tax,
            'order_tax' => (float) $order->order_tax,
            'total_tax' => (float) $order->total_tax,
            'shipping' => (float) $order->shipping,
            'grand_total' => (float) $order->grand_total,
            'paid' => (float) $order->paid,
            'sale_status' => $order->sale_status,
            'delivery_status' => $order->delivery_status,
            'delivery_status_text' => $order->delivery_status_text,
            'payment_status' => $order->payment_status,
            'total_items' => $order->total_items,
            'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
            'phieu_xuat_api_code' => $order->phieu_xuat_api_code,
            'vat_no' => $order->vat_no,
            'invoice_status' => $order->invoice_status,
            'synced_at' => $order->synced_at,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,

            // Thống kê
            'total_purchased_items' => $purchasedItems->count(),
            'total_gift_items' => $groupedGiftItems->count(),
            'total_product_discount' => (float) $totalProductDiscount,
            'total_batch_date_discount' => (float) $totalBatchDateDiscount,
            'total_order_discount' => (float) $totalOrderDiscount,
            'has_product_promotions' => $productPromotions->isNotEmpty(),
            'has_batch_date_promotions' => $batchDatePromotions->isNotEmpty(),
            'has_order_promotions' => $totalPromotions->isNotEmpty(),

            // Sản phẩm mua (kèm khuyến mãi theo sản phẩm)
            'purchased_items' => $formattedPurchasedItems->toArray(),

            // Khuyến mãi theo hóa đơn (promotion_type = 'total')
            'order_promotions' => $formattedOrderPromotions->toArray(),

            // Tất cả quà tặng (đã gộp theo product_id)
            'gift_items' => $groupedGiftItems->toArray(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết đơn hàng thành công',
            'data' => $formattedOrder
        ], 200);
    }

    // Helper function
    private function formatDateTime($dateString)
    {
        if (!$dateString) return '';

        $date = new \DateTime($dateString);
        return $date->format('d/m/Y H:i');
    }

    //Công nợ tổng hợp
    public function getCustomerDebt(Request $request)
    {
        try {

            $user = Auth::user();
            $customerId = $user->id_customer;

            // Khởi tạo query builder
            $query = DB::table('erp_orders');

            // Thêm điều kiện lọc theo customer_id nếu có
            if ($customerId) {
                $query->where('customer_id', $customerId);
            }

            // Tính tổng tiền mua hàng (tất cả đơn hàng)
            $tongTienMua = (clone $query)->sum('grand_total');

            // Tính tổng tiền đã thanh toán
            $tongDaThanhToan = (clone $query)
                ->where('payment_status', 'paid')
                ->sum('grand_total');

            // Tính tổng công nợ (chưa thanh toán)
            $tongCongNo = (clone $query)
                ->where('payment_status', 'chuathanhtoan')
                ->sum('grand_total');

            // Đếm số đơn hàng
            $tongDonHang = (clone $query)->count();
            $donDaThanhToan = (clone $query)->where('payment_status', 'paid')->count();
            $donChuaThanhToan = (clone $query)->where('payment_status', 'chuathanhtoan')->count();

            // Trả về kết quả
            return response()->json([
                'success' => true,
                'data' => [
                    'tong_tien_mua' => number_format($tongTienMua, 0, ',', '.'),
                    'tong_da_thanh_toan' => number_format($tongDaThanhToan, 0, ',', '.'),
                    'tong_cong_no' => number_format($tongCongNo, 0, ',', '.'),
                    'tong_don_hang' => $tongDonHang,
                    'don_da_thanh_toan' => $donDaThanhToan,
                    'don_chua_thanh_toan' => $donChuaThanhToan,
                    // Giá trị gốc không format (để sử dụng cho tính toán)
                    'raw_values' => [
                        'tong_tien_mua' => (float) $tongTienMua,
                        'tong_da_thanh_toan' => (float) $tongDaThanhToan,
                        'tong_cong_no' => (float) $tongCongNo,
                    ]
                ],
                'filters' => [
                    'customer_id' => $customerId,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy thông tin công nợ',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //Lấy đơn hàng theo ngày
    public function getOrderByDay(Request $request)
    {
        try {
            $user = Auth::user();
            $customerId = $user->id_customer;

            $ordersByDayWarehouse = DB::table('erp_orders as o')
                ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
                ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
                ->where('o.customer_id', $customerId)
                ->select(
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

            return response()->json([
                'success' => true,
                'data' => $ordersByDayWarehouse,
                'filters' => [
                    'customer_id' => $customerId,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy đơn hàng theo ngày',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    //Lấy đơn hàng theo ngày hóa đơn công nợ
    public function invoice(Request $request)
    {
        try {
            $user = Auth::user();
            $customerId = $user->id_customer;

            $items = DB::table('erp_orders as o')
                ->select(
                    'o.id as order_id',
                    'o.date',
                    'o.reference_no',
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
                ->orderBy('o.date', 'desc')
                ->get();

            // Group theo order_id để hiển thị theo từng đơn hàng
            $debtInvoices = $items->groupBy('order_id')->map(function ($orderItems, $orderId) {
                $firstItem = $orderItems->first();

                return [
                    'order_id' => $orderId,
                    'order_date' => $firstItem->date,
                    'reference_no' => $firstItem->reference_no,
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

            return response()->json([
                'success' => true,
                'data' => $debtInvoices,
                'filters' => [
                    'customer_id' => $customerId,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy hóa đơn công nợ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //Lấy danh sách đơn hàng với thông tin chi tiết
    public function getOrder(Request $request)
    {
        try {
            $user = Auth::user();
            $customerId = $user->id_customer;

            $rows = DB::table('erp_orders as o')
                ->join('erp_order_items as oi', 'o.id', '=', 'oi.erp_order_id')
                ->leftJoin('warehouse as w', 'o.warehouse_id', '=', 'w.id')
                ->where('o.customer_id', $customerId)
                ->select(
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
            $orders = $rows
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

            return response()->json([
                'success' => true,
                'data' => [
                    'total_orders' => $orders->count(),
                    'orders' => $orders
                ],
                'filters' => [
                    'customer_id' => $customerId,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy danh sách đơn hàng theo trạng thái từ ERP
     * Bao gồm: pending, delivering, completed, delivery_failed
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrdersByStatus(Request $request)
    {
        try {
            $customerId = Auth::user()->id_customer;

            // Validate query params
            $request->validate([
                'per_page' => 'nullable|integer|min:1|max:100',
                'page' => 'nullable|integer|min:1',
                'status' => 'nullable|string|in:pending,delivering,completed,delivery_failed,all',
                'time_range' => 'nullable|string|in:3_months,6_months,all'
            ]);

            $perPage = $request->query('per_page', 15);
            $page = $request->query('page', 1);
            $statusFilter = $request->query('status', 'all');
            $timeRange = $request->query('time_range', 'all');

            // Xác định các trạng thái cần lấy dựa trên filter
            if ($statusFilter === 'all' || empty($statusFilter)) {
                // Lấy tất cả trạng thái
                $statuses = ['pending', 'delivering', 'completed', 'delivery_failed'];
            } else {
                // Lấy trạng thái được chỉ định
                $statuses = [$statusFilter];
            }

            // Xây dựng query cơ bản
            $query = DB::table('erp_orders')
                ->where('customer_id', $customerId)
                ->whereIn('sale_status', $statuses);

            // Áp dụng filter theo thời gian
            if ($timeRange === '3_months') {
                // Lấy đơn hàng trong 3 tháng gần đây
                $startDate = now()->subMonths(3)->startOfDay();
                $query->where('date', '>=', $startDate);
            } elseif ($timeRange === '6_months') {
                // Lấy đơn hàng trong 6 tháng gần đây
                $startDate = now()->subMonths(6)->startOfDay();
                $query->where('date', '>=', $startDate);
            }
            // Nếu 'all' thì không filter theo thời gian

            // Đếm tổng số record
            $total = $query->count();

            // Lấy dữ liệu với phân trang
            $orders = $query
                ->orderBy('date', 'desc')
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            if ($orders->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'orders' => [],
                        'pagination' => [
                            'current_page' => $page,
                            'total' => 0,
                            'per_page' => $perPage,
                            'last_page' => 0,
                            'from' => 0,
                            'to' => 0,
                        ]
                    ],
                    'message' => 'Không có đơn hàng nào phù hợp'
                ], 200);
            }

            // Lấy order IDs để query dữ liệu liên quan
            $orderIds = $orders->pluck('id')->toArray();

            // Lấy tất cả items cho các đơn hàng
            $allItems = DB::table('erp_order_items')
                ->whereIn('erp_order_id', $orderIds)
                ->get()
                ->groupBy('erp_order_id');

            // Lấy promotions cho các đơn hàng
            $promotions = DB::table('erp_order_promotions')
                ->whereIn('erp_order_id', $orderIds)
                ->get();

            // Lấy gifts từ bảng erp_promotion_gifts
            $promotionGifts = collect();
            if ($promotions->isNotEmpty()) {
                $promotionIds = $promotions->pluck('id')->toArray();
                $promotionGifts = DB::table('erp_promotion_gifts')
                    ->whereIn('erp_order_promotion_id', $promotionIds)
                    ->get();
            }

            // Format dữ liệu trả về
            $formattedOrders = $orders->map(function ($order) use ($allItems, $promotions, $promotionGifts) {
                $orderItems = $allItems->get($order->id, collect());

                // Phân loại sản phẩm: gift_id = 0 là sản phẩm mua, gift_id != 0 là quà tặng
                $purchasedItems = $orderItems->where('gift_id', 0);
                $giftItems = $orderItems->where('gift_id', '!=', 0);

                // Lấy tất cả promotions của đơn này
                $allOrderPromotions = $promotions->where('erp_order_id', $order->id);

                // Phân loại promotions theo type
                // 1. Product promotions (promotion_type = 'product') - gắn với từng sản phẩm
                $productPromotions = $allOrderPromotions->where('promotion_type', 'product');
                // 2. Batch date promotions (promotion_type = 'batch_date') - gắn với từng sản phẩm
                $batchDatePromotions = $allOrderPromotions->where('promotion_type', 'batch_date');
                // 3. Order/Total promotions (promotion_type = 'total') - áp dụng cho cả hóa đơn
                $totalPromotions = $allOrderPromotions->where('promotion_type', 'total');

                // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
                $formattedPurchasedItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
                    // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
                    $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                        return $promo->sale_item_id == $item->id;
                    });

                    // Tìm các khuyến mãi theo lô date áp dụng cho item này
                    $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                        return $promo->sale_item_id == $item->id;
                    });

                    // Format khuyến mãi theo sản phẩm với quà tặng
                    $formattedPromotions = $itemPromotions->map(function ($promotion) use ($promotionGifts) {
                        // Tìm quà tặng của khuyến mãi này (dựa vào erp_order_promotion_id)
                        $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                        return [
                            'id' => $promotion->id,
                            'promotion_id' => $promotion->promotion_id,
                            'promotion_code' => $promotion->promotion_code,
                            'promotion_name' => $promotion->promotion_name,
                            'promotion_type' => $promotion->promotion_type,
                            'promotion_type_label' => $promotion->promotion_type_label,
                            'is_stackable' => (bool) $promotion->is_stackable,
                            'discount_percent' => (float) $promotion->discount_percent,
                            'discount_amount' => (float) $promotion->discount_amount,
                            'discount_total' => (float) $promotion->discount_total,
                            'discount_text' => $promotion->discount_text,
                            'summary_text' => $promotion->summary_text,
                            'gifts' => $gifts->map(function ($gift) {
                                return [
                                    'id' => $gift->id,
                                    'product_id' => $gift->product_id,
                                    'product_code' => $gift->product_code,
                                    'product_name' => $gift->product_name,
                                    'quantity' => (float) $gift->quantity,
                                    'is_gift' => (bool) $gift->is_gift,
                                ];
                            })->values()->toArray(),
                        ];
                    })->values();

                    // Format khuyến mãi theo lô date với quà tặng
                    $formattedBatchDatePromotions = $batchDateItemPromotions->map(function ($promotion) use ($promotionGifts) {
                        $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                        return [
                            'id' => $promotion->id,
                            'promotion_id' => $promotion->promotion_id,
                            'promotion_code' => $promotion->promotion_code,
                            'promotion_name' => $promotion->promotion_name,
                            'promotion_type' => $promotion->promotion_type,
                            'promotion_type_label' => $promotion->promotion_type_label ?? 'Khuyến mãi lô date',
                            'is_stackable' => (bool) $promotion->is_stackable,
                            'discount_percent' => (float) $promotion->discount_percent,
                            'discount_amount' => (float) $promotion->discount_amount,
                            'discount_total' => (float) $promotion->discount_total,
                            'discount_text' => $promotion->discount_text,
                            'summary_text' => $promotion->summary_text,
                            'gifts' => $gifts->map(function ($gift) {
                                return [
                                    'id' => $gift->id,
                                    'product_id' => $gift->product_id,
                                    'product_code' => $gift->product_code,
                                    'product_name' => $gift->product_name,
                                    'quantity' => (float) $gift->quantity,
                                    'is_gift' => (bool) $gift->is_gift,
                                ];
                            })->values()->toArray(),
                        ];
                    })->values();

                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_code' => $item->product_code,
                        'product_name' => $item->product_name,
                        'product_unit_code' => $item->product_unit_code,
                        'quantity' => (float) $item->quantity,
                        'unit_price' => (float) $item->unit_price,
                        'real_unit_price' => (float) $item->real_unit_price,
                        'item_discount' => (float) $item->item_discount,
                        'item_tax' => (float) $item->item_tax,
                        'subtotal' => (float) $item->subtotal,
                        'product_image' => $item->product_image,
                        // Khuyến mãi theo sản phẩm (promotion_type = 'product')
                        'promotions' => $formattedPromotions->toArray(),
                        // Khuyến mãi theo lô date (promotion_type = 'batch_date')
                        'batch_date_promotions' => $formattedBatchDatePromotions->toArray(),
                    ];
                })->values();

                // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
                $formattedOrderPromotions = $totalPromotions->map(function ($promotion) use ($promotionGifts) {
                    // Tìm quà tặng của khuyến mãi hóa đơn
                    $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                    return [
                        'id' => $promotion->id,
                        'promotion_id' => $promotion->promotion_id,
                        'promotion_code' => $promotion->promotion_code,
                        'promotion_name' => $promotion->promotion_name,
                        'promotion_type' => $promotion->promotion_type,
                        'promotion_type_label' => $promotion->promotion_type_label,
                        'is_stackable' => (bool) $promotion->is_stackable,
                        'discount_percent' => (float) $promotion->discount_percent,
                        'discount_amount' => (float) $promotion->discount_amount,
                        'discount_total' => (float) $promotion->discount_total,
                        'discount_text' => $promotion->discount_text,
                        'summary_text' => $promotion->summary_text,
                        'base_total' => (float) $promotion->base_total,
                        'total_percent' => (float) $promotion->total_percent,
                        // Quà tặng theo hóa đơn
                        'gifts' => $gifts->map(function ($gift) {
                            return [
                                'id' => $gift->id,
                                'product_id' => $gift->product_id,
                                'product_code' => $gift->product_code,
                                'product_name' => $gift->product_name,
                                'quantity' => (float) $gift->quantity,
                                'is_gift' => (bool) $gift->is_gift,
                            ];
                        })->values()->toArray(),
                    ];
                })->values();

                // Format sản phẩm quà tặng (từ erp_order_items có gift_id != 0)
                // Gộp các quà tặng giống nhau theo product_id
                $groupedGiftItems = $giftItems->groupBy('product_id')->map(function ($items) {
                    $firstItem = $items->first();
                    $totalQuantity = $items->sum('quantity');

                    return [
                        'product_id' => $firstItem->product_id,
                        'product_code' => $firstItem->product_code,
                        'product_name' => $firstItem->product_name,
                        'product_unit_code' => $firstItem->product_unit_code,
                        'quantity' => (float) $totalQuantity,
                        'is_gift' => true,
                        'product_image' => $firstItem->product_image,
                    ];
                })->values();

                // Tính tổng chiết khấu từ khuyến mãi sản phẩm
                $totalProductDiscount = $productPromotions->sum('discount_total');
                // Tính tổng chiết khấu từ khuyến mãi lô date
                $totalBatchDateDiscount = $batchDatePromotions->sum('discount_total');
                // Tính tổng chiết khấu từ khuyến mãi hóa đơn
                $totalOrderDiscount = $totalPromotions->sum('discount_total');

                // Xác định trạng thái label
                $statusLabels = [
                    'pending' => 'Chờ xử lý',
                    'delivering' => 'Đang giao',
                    'completed' => 'Thành công',
                    'delivery_failed' => 'Giao thất bại',
                ];

                // Format thông tin đơn hàng
                return [
                    'id' => $order->id,
                    'order_type' => 'erp',
                    'reference_no' => $order->reference_no,
                    'date' => $order->date,
                    'customer_name' => $order->customer_name,
                    'customer_address' => $order->customer_address,
                    'customer_phone' => $order->customer_phone,
                    'sales_name' => $order->sales_name,
                    'warehouse_name' => $order->warehouse_name,
                    'warehouse_code' => $order->warehouse_code,
                    'total' => (float) $order->total,
                    'total_discount' => (float) $order->total_discount,
                    'total_tax' => (float) $order->total_tax,
                    'grand_total' => (float) $order->grand_total,
                    'paid' => (float) $order->paid,
                    'sale_status' => $order->sale_status,
                    'status_label' => $statusLabels[$order->sale_status] ?? $order->sale_status,
                    'delivery_status_text' => $order->delivery_status_text,
                    'payment_status' => $order->payment_status,
                    'total_items' => $order->total_items,
                    'synced_at' => $order->synced_at,
                    'created_at' => $order->created_at,

                    // Thống kê
                    'total_purchased_items' => $purchasedItems->count(),
                    'total_gift_items' => $groupedGiftItems->count(),
                    'total_product_discount' => (float) $totalProductDiscount,
                    'total_batch_date_discount' => (float) $totalBatchDateDiscount,
                    'total_order_discount' => (float) $totalOrderDiscount,
                    'has_product_promotions' => $productPromotions->isNotEmpty(),
                    'has_batch_date_promotions' => $batchDatePromotions->isNotEmpty(),
                    'has_order_promotions' => $totalPromotions->isNotEmpty(),

                    // Sản phẩm mua (kèm khuyến mãi theo sản phẩm và lô date)
                    'purchased_items' => $formattedPurchasedItems->toArray(),

                    // Khuyến mãi theo hóa đơn (promotion_type = 'total')
                    'order_promotions' => $formattedOrderPromotions->toArray(),

                    // Tất cả quà tặng (từ erp_order_items có gift_id != 0) - đã gộp theo product_id
                    'gift_items' => $groupedGiftItems->toArray(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'orders' => $formattedOrders->values(),
                    'pagination' => [
                        'current_page' => $page,
                        'total' => $total,
                        'per_page' => $perPage,
                        'last_page' => ceil($total / $perPage),
                        'from' => (($page - 1) * $perPage) + 1,
                        'to' => min($page * $perPage, $total),
                    ]
                ],
                'filters' => [
                    'customer_id' => $customerId,
                    'included_statuses' => $statuses,
                    'time_range' => $timeRange,
                    'time_range_label' => $timeRange === '3_months' ? '3 tháng gần đây' : ($timeRange === '6_months' ? '6 tháng gần đây' : 'Tất cả')
                ]
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy chi tiết đơn hàng ERP theo ID
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getErpOrderDetailById(Request $request)
    {
        try {
            $customerId = Auth::user()->id_customer;

            // Validate params
            $request->validate([
                'id' => 'required|integer'
            ]);

            $orderId = $request->query('id');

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
            $promotions = DB::table('erp_order_promotions')
                ->where('erp_order_id', $orderId)
                ->get();

            // Phân loại promotions theo type
            $productPromotions = $promotions->where('promotion_type', 'product');
            $batchDatePromotions = $promotions->where('promotion_type', 'batch_date');
            $totalPromotions = $promotions->where('promotion_type', 'total');

            // Lấy gifts từ bảng erp_promotion_gifts
            $promotionGifts = collect();
            if ($promotions->isNotEmpty()) {
                $promotionIds = $promotions->pluck('id')->toArray();
                $promotionGifts = DB::table('erp_promotion_gifts')
                    ->whereIn('erp_order_promotion_id', $promotionIds)
                    ->get();
            }

            // Format sản phẩm mua với khuyến mãi theo sản phẩm và lô date
            $formattedPurchasedItems = $purchasedItems->map(function ($item) use ($productPromotions, $batchDatePromotions, $promotionGifts) {
                // Tìm các khuyến mãi theo sản phẩm áp dụng cho item này (dựa vào sale_item_id)
                $itemPromotions = $productPromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                });

                // Tìm các khuyến mãi theo lô date áp dụng cho item này
                $batchDateItemPromotions = $batchDatePromotions->filter(function ($promo) use ($item) {
                    return $promo->sale_item_id == $item->id;
                });

                // Format khuyến mãi theo sản phẩm với quà tặng
                $formattedPromotions = $itemPromotions->map(function ($promotion) use ($promotionGifts) {
                    // Tìm quà tặng của khuyến mãi này (dựa vào erp_order_promotion_id)
                    $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                    return [
                        'id' => $promotion->id,
                        'promotion_id' => $promotion->promotion_id,
                        'promotion_code' => $promotion->promotion_code,
                        'promotion_name' => $promotion->promotion_name,
                        'promotion_type' => $promotion->promotion_type,
                        'promotion_type_label' => $promotion->promotion_type_label,
                        'is_stackable' => (bool) $promotion->is_stackable,
                        'discount_percent' => (float) $promotion->discount_percent,
                        'discount_amount' => (float) $promotion->discount_amount,
                        'discount_total' => (float) $promotion->discount_total,
                        'discount_text' => $promotion->discount_text,
                        'summary_text' => $promotion->summary_text,
                        'gifts' => $gifts->map(function ($gift) {
                            return [
                                'id' => $gift->id,
                                'product_id' => $gift->product_id,
                                'product_code' => $gift->product_code,
                                'product_name' => $gift->product_name,
                                'quantity' => (float) $gift->quantity,
                                'is_gift' => (bool) $gift->is_gift,
                            ];
                        })->values()->toArray(),
                    ];
                })->values();

                // Format khuyến mãi theo lô date với quà tặng
                $formattedBatchDatePromotions = $batchDateItemPromotions->map(function ($promotion) use ($promotionGifts) {
                    $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                    return [
                        'id' => $promotion->id,
                        'promotion_id' => $promotion->promotion_id,
                        'promotion_code' => $promotion->promotion_code,
                        'promotion_name' => $promotion->promotion_name,
                        'promotion_type' => $promotion->promotion_type,
                        'promotion_type_label' => $promotion->promotion_type_label ?? 'Khuyến mãi lô date',
                        'is_stackable' => (bool) $promotion->is_stackable,
                        'discount_percent' => (float) $promotion->discount_percent,
                        'discount_amount' => (float) $promotion->discount_amount,
                        'discount_total' => (float) $promotion->discount_total,
                        'discount_text' => $promotion->discount_text,
                        'summary_text' => $promotion->summary_text,
                        'gifts' => $gifts->map(function ($gift) {
                            return [
                                'id' => $gift->id,
                                'product_id' => $gift->product_id,
                                'product_code' => $gift->product_code,
                                'product_name' => $gift->product_name,
                                'quantity' => (float) $gift->quantity,
                                'is_gift' => (bool) $gift->is_gift,
                            ];
                        })->values()->toArray(),
                    ];
                })->values();

                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_code' => $item->product_code,
                    'product_name' => $item->product_name,
                    'product_unit_code' => $item->product_unit_code,
                    'quantity' => (float) $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'real_unit_price' => (float) $item->real_unit_price,
                    'item_discount' => (float) $item->item_discount,
                    'item_tax' => (float) $item->item_tax,
                    'subtotal' => (float) $item->subtotal,
                    'product_image' => $item->product_image,
                    // Khuyến mãi theo sản phẩm (promotion_type = 'product')
                    'promotions' => $formattedPromotions->toArray(),
                    // Khuyến mãi theo lô date (promotion_type = 'batch_date')
                    'batch_date_promotions' => $formattedBatchDatePromotions->toArray(),
                ];
            })->values();

            // Format khuyến mãi theo hóa đơn (promotion_type = 'total')
            $formattedOrderPromotions = $totalPromotions->map(function ($promotion) use ($promotionGifts) {
                // Tìm quà tặng của khuyến mãi hóa đơn
                $gifts = $promotionGifts->where('erp_order_promotion_id', $promotion->id);

                return [
                    'id' => $promotion->id,
                    'promotion_id' => $promotion->promotion_id,
                    'promotion_code' => $promotion->promotion_code,
                    'promotion_name' => $promotion->promotion_name,
                    'promotion_type' => $promotion->promotion_type,
                    'promotion_type_label' => $promotion->promotion_type_label,
                    'is_stackable' => (bool) $promotion->is_stackable,
                    'discount_percent' => (float) $promotion->discount_percent,
                    'discount_amount' => (float) $promotion->discount_amount,
                    'discount_total' => (float) $promotion->discount_total,
                    'discount_text' => $promotion->discount_text,
                    'summary_text' => $promotion->summary_text,
                    'base_total' => (float) $promotion->base_total,
                    'total_percent' => (float) $promotion->total_percent,
                    // Quà tặng theo hóa đơn
                    'gifts' => $gifts->map(function ($gift) {
                        return [
                            'id' => $gift->id,
                            'product_id' => $gift->product_id,
                            'product_code' => $gift->product_code,
                            'product_name' => $gift->product_name,
                            'quantity' => (float) $gift->quantity,
                            'is_gift' => (bool) $gift->is_gift,
                        ];
                    })->values()->toArray(),
                ];
            })->values();

            // Format sản phẩm quà tặng (từ erp_order_items có gift_id != 0)
            // Gộp các quà tặng giống nhau theo product_id
            $groupedGiftItems = $giftItems->groupBy('product_id')->map(function ($items) {
                $firstItem = $items->first();
                $totalQuantity = $items->sum('quantity');

                return [
                    'product_id' => $firstItem->product_id,
                    'product_code' => $firstItem->product_code,
                    'product_name' => $firstItem->product_name,
                    'product_unit_code' => $firstItem->product_unit_code,
                    'quantity' => (float) $totalQuantity,
                    'is_gift' => true,
                    'product_image' => $firstItem->product_image,
                ];
            })->values();

            // Tính tổng chiết khấu từ khuyến mãi sản phẩm
            $totalProductDiscount = $productPromotions->sum('discount_total');
            // Tính tổng chiết khấu từ khuyến mãi lô date
            $totalBatchDateDiscount = $batchDatePromotions->sum('discount_total');
            // Tính tổng chiết khấu từ khuyến mãi hóa đơn
            $totalOrderDiscount = $totalPromotions->sum('discount_total');

            // Xác định trạng thái label
            $statusLabels = [
                'pending' => 'Chờ xử lý',
                'delivering' => 'Đang giao',
                'completed' => 'Thành công',
                'delivery_failed' => 'Giao thất bại',
            ];

            // Format thông tin đơn hàng chi tiết
            $formattedOrder = [
                'id' => $order->id,
                'order_type' => 'erp',
                'reference_no' => $order->reference_no,
                'date' => $order->date,
                'customer_id' => $order->customer_id,
                'customer_name' => $order->customer_name,
                'customer_address' => $order->customer_address,
                'customer_phone' => $order->customer_phone,
                'customer_email' => $order->customer_email,
                'sales_name' => $order->sales_name,
                'sales_phone' => $order->sales_phone,
                'dieu_phoi_name' => $order->dieu_phoi_name,
                'biller_id' => $order->biller_id,
                'biller_name' => $order->biller_name,
                'warehouse_id' => $order->warehouse_id,
                'warehouse_name' => $order->warehouse_name,
                'warehouse_code' => $order->warehouse_code,
                'note' => $order->note,
                'staff_note' => $order->staff_note,
                'total' => (float) $order->total,
                'product_discount' => (float) $order->product_discount,
                'order_discount' => (float) $order->order_discount,
                'total_discount' => (float) $order->total_discount,
                'product_tax' => (float) $order->product_tax,
                'order_tax' => (float) $order->order_tax,
                'total_tax' => (float) $order->total_tax,
                'shipping' => (float) $order->shipping,
                'grand_total' => (float) $order->grand_total,
                'paid' => (float) $order->paid,
                'sale_status' => $order->sale_status,
                'status_label' => $statusLabels[$order->sale_status] ?? $order->sale_status,
                'delivery_status' => $order->delivery_status,
                'delivery_status_text' => $order->delivery_status_text,
                'payment_status' => $order->payment_status,
                'total_items' => $order->total_items,
                'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                'phieu_xuat_api_code' => $order->phieu_xuat_api_code,
                'vat_no' => $order->vat_no,
                'invoice_status' => $order->invoice_status,
                'synced_at' => $order->synced_at,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,

                // Thống kê
                'total_purchased_items' => $purchasedItems->count(),
                'total_gift_items' => $groupedGiftItems->count(),
                'total_product_discount' => (float) $totalProductDiscount,
                'total_batch_date_discount' => (float) $totalBatchDateDiscount,
                'total_order_discount' => (float) $totalOrderDiscount,
                'has_product_promotions' => $productPromotions->isNotEmpty(),
                'has_batch_date_promotions' => $batchDatePromotions->isNotEmpty(),
                'has_order_promotions' => $totalPromotions->isNotEmpty(),

                // Sản phẩm mua (kèm khuyến mãi theo sản phẩm và lô date)
                'purchased_items' => $formattedPurchasedItems->toArray(),

                // Khuyến mãi theo hóa đơn (promotion_type = 'total')
                'order_promotions' => $formattedOrderPromotions->toArray(),

                // Tất cả quà tặng (từ erp_order_items có gift_id != 0) - đã gộp theo product_id
                'gift_items' => $groupedGiftItems->toArray(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Lấy chi tiết đơn hàng thành công',
                'data' => $formattedOrder
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy chi tiết đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
