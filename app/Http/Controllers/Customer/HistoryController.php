<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        // Lấy user hiện tại -> id_customer đã đăng nhập
        $customer_id = Auth::user()->id_customer;

        if (!$customer_id) {
            return redirect()->back()->with('error', 'Không tìm thấy thông tin khách hàng');
        }

        // Lấy danh sách đơn hàng từ ERP
        $ordersQuery = DB::table('erp_orders as eo')
            ->leftJoin('warehouse as w', 'eo.warehouse_id', '=', 'w.id')
            ->where('eo.customer_id', $customer_id)
            ->select(
                'eo.id',
                'eo.customer_id',
                'eo.warehouse_id',
                'eo.date',
                'eo.reference_no',
                'eo.sale_status',
                'eo.payment_status',
                'eo.grand_total',
                'eo.paid',
                'eo.created_at',
                'w.name as warehouse_name'
            )
            ->orderBy('eo.created_at', 'desc');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $ordersQuery->where(function ($query) use ($search) {
                $query->where('eo.reference_no', 'like', "%{$search}%")
                    ->orWhere('w.name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $ordersQuery->whereDate('eo.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $ordersQuery->whereDate('eo.date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $ordersQuery->where('eo.sale_status', $request->status);
        }

        // Lấy tất cả orders để tính thống kê
        $allOrders = DB::table('erp_orders')
            ->where('customer_id', $customer_id)
            ->get();

        // Tính toán thống kê
        $total_orders = $allOrders->count();
        $total_order_completed = $allOrders->where('sale_status', 'completed')->count();
        $total_order_failed = $allOrders->where('sale_status', 'delivery_failed')->count();
        $total_value_orders = $allOrders->sum('grand_total');

        // Format tổng giá trị chuẩn web bán hàng
        $total_value_formatted = number_format($total_value_orders);

        // Phân trang
        $perPage = 10;
        $orders = $ordersQuery->paginate($perPage);

        // Lấy items cho mỗi đơn hàng
        $orderIds = $orders->pluck('id')->toArray();

        if (!empty($orderIds)) {
            $items = DB::table('erp_order_items')
                ->whereIn('erp_order_id', $orderIds)
                ->where('gift_id', 0) // Chỉ lấy sản phẩm thật, không lấy quà tặng
                ->get()
                ->groupBy('erp_order_id');

            // Gắn items vào mỗi order
            foreach ($orders as $order) {
                $orderItems = $items->get($order->id, collect());
                $order->items = $orderItems->values();
                $order->total_items = $orderItems->count();

                // Lấy 2 sản phẩm đầu tiên để hiển thị
                $order->display_items = $orderItems->take(2);
                $order->remaining_items = max(0, $orderItems->count() - 2);
            }
        }

        // Kiểm tra nếu là AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('customer.history.partials.table_rows', compact('orders'))->render(),
                'pagination_html' => view('customer.history.partials.pagination', compact('orders'))->render(),
                'pagination_data' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                    'per_page' => $orders->perPage(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem()
                ]
            ]);
        }

        return view('customer.history.index', compact(
            'orders',
            'total_orders',
            'total_order_completed',
            'total_order_failed',
            'total_value_formatted'
        ));
    }

    /**
     * Proxy API call to get frequently purchased products
     * Solves CORS issue by calling external API from server-side
     */
    public function getFrequentProducts(Request $request)
    {
        $customerId = $request->input('customer_id', Auth::user()->id_customer ?? 0);
        $limit = $request->input('limit', 6);

        $this->debugFrequentProducts('Incoming frequent products request', [
            'customer_id' => $customerId,
            'limit' => (int) $limit,
            'user_id' => Auth::id(),
        ]);

        if (!$customerId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer ID is required'
            ], 400);
        }

        try {
            $apiUrl = "https://erp.kimdopharma.com/api_sync/api_customer_frequently_purchased";
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-API-KEY' => env('ERP_API_KEY')
            ])->get($apiUrl, [
                'customer_id' => $customerId,
                'limit' => $limit
            ]);

            if ($response->successful()) {
                $payload = $response->json();

                $this->debugFrequentProducts('ERP frequent products response received', [
                    'customer_id' => $customerId,
                    'status' => $response->status(),
                    'data_count' => is_array($payload['data'] ?? null) ? count($payload['data']) : 0,
                    'sample_products' => collect($payload['data'] ?? [])->take(3)->map(function ($product) {
                        return [
                            'product_id' => data_get($product, 'product_id'),
                            'code' => data_get($product, 'code'),
                            'image' => data_get($product, 'image'),
                            'product_image' => data_get($product, 'product_image'),
                            'image_url' => data_get($product, 'image_url'),
                        ];
                    })->values()->all(),
                ]);

                return response()->json($this->normalizeFrequentProductsResponse($payload));
            }

            Log::warning('[frequent-products] ERP request failed', [
                'customer_id' => $customerId,
                'limit' => (int) $limit,
                'status' => $response->status(),
                'body_excerpt' => substr($response->body(), 0, 1000),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch frequent products'
            ], $response->status());
        } catch (\Exception $e) {
            Log::error('[frequent-products] Exception while fetching products', [
                'customer_id' => $customerId,
                'limit' => (int) $limit,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching frequent products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function normalizeFrequentProductsResponse(array $payload): array
    {
        if (($payload['status'] ?? null) !== 'success' || !is_array($payload['data'] ?? null)) {
            $this->debugFrequentProducts('Skip normalization because payload is not successful', [
                'status' => $payload['status'] ?? null,
                'has_data_array' => is_array($payload['data'] ?? null),
            ]);

            return $payload;
        }

        $lookup = $this->buildFrequentProductImageLookup($payload['data']);

        $this->debugFrequentProducts('Normalizing frequent products payload', [
            'data_count' => count($payload['data']),
            'lookup_by_id_count' => count($lookup['by_id']),
            'lookup_by_code_count' => count($lookup['by_code']),
        ]);

        $payload['data'] = array_map(function ($product) use ($lookup) {
            if (!is_array($product)) {
                return $product;
            }

            $resolution = $this->resolveFrequentProductImage($product, $lookup);
            $resolvedImage = $resolution['image'];

            if (empty($product['image'])) {
                $product['image'] = $resolvedImage;
            }

            if (empty($product['product_image'])) {
                $product['product_image'] = $resolvedImage;
            }

            $product['image_url'] = $this->formatFrequentProductImageUrl($resolvedImage);

            $this->debugFrequentProducts('Resolved frequent product image', [
                'product_id' => $product['product_id'] ?? null,
                'code' => $product['code'] ?? null,
                'name' => $product['name'] ?? null,
                'source' => $resolution['source'],
                'direct_candidate' => $resolution['direct_candidate'],
                'lookup_image_by_id' => $resolution['lookup_image_by_id'],
                'lookup_image_by_code' => $resolution['lookup_image_by_code'],
                'resolved_image' => $resolvedImage,
                'resolved_image_url' => $product['image_url'],
            ]);

            return $product;
        }, $payload['data']);

        return $payload;
    }

    private function buildFrequentProductImageLookup(array $products): array
    {
        $productIds = collect($products)
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();

        $productCodes = collect($products)
            ->pluck('code')
            ->filter()
            ->unique()
            ->values();

        if ($productIds->isEmpty() && $productCodes->isEmpty()) {
            return [
                'by_id' => [],
                'by_code' => [],
            ];
        }

        $records = DB::table('erp_order_items')
            ->select('product_id', 'product_code', 'product_image')
            ->whereNotNull('product_image')
            ->where('product_image', '!=', '')
            ->where(function ($query) use ($productIds, $productCodes) {
                if ($productIds->isNotEmpty()) {
                    $query->orWhereIn('product_id', $productIds->all());
                }

                if ($productCodes->isNotEmpty()) {
                    $query->orWhereIn('product_code', $productCodes->all());
                }
            })
            ->orderByDesc('id')
            ->get();

        $lookup = [
            'by_id' => [],
            'by_code' => [],
        ];

        foreach ($records as $record) {
            if ($record->product_id && !isset($lookup['by_id'][$record->product_id])) {
                $lookup['by_id'][$record->product_id] = $record->product_image;
            }

            if (!empty($record->product_code) && !isset($lookup['by_code'][$record->product_code])) {
                $lookup['by_code'][$record->product_code] = $record->product_image;
            }
        }

        $this->debugFrequentProducts('Built frequent product image lookup', [
            'record_count' => $records->count(),
            'lookup_by_id_keys' => array_slice(array_keys($lookup['by_id']), 0, 10),
            'lookup_by_code_keys' => array_slice(array_keys($lookup['by_code']), 0, 10),
        ]);

        return $lookup;
    }

    private function resolveFrequentProductImage(array $product, array $lookup): array
    {
        $directImage = $this->extractFrequentProductImageCandidate($product);
        $productId = $product['product_id'] ?? null;
        $productCode = $product['code'] ?? null;

        $lookupImageById = $productId ? ($lookup['by_id'][$productId] ?? null) : null;
        $lookupImageByCode = $productCode ? ($lookup['by_code'][$productCode] ?? null) : null;

        if ($this->isUsableFrequentProductImage($directImage)) {
            return [
                'image' => $directImage,
                'source' => 'payload',
                'direct_candidate' => $directImage,
                'lookup_image_by_id' => $lookupImageById,
                'lookup_image_by_code' => $lookupImageByCode,
            ];
        }

        if ($productId && !empty($lookupImageById)) {
            return [
                'image' => $lookupImageById,
                'source' => 'erp_order_items.product_id',
                'direct_candidate' => $directImage,
                'lookup_image_by_id' => $lookupImageById,
                'lookup_image_by_code' => $lookupImageByCode,
            ];
        }

        if ($productCode && !empty($lookupImageByCode)) {
            return [
                'image' => $lookupImageByCode,
                'source' => 'erp_order_items.product_code',
                'direct_candidate' => $directImage,
                'lookup_image_by_id' => $lookupImageById,
                'lookup_image_by_code' => $lookupImageByCode,
            ];
        }

        return [
            'image' => null,
            'source' => 'default_fallback',
            'direct_candidate' => $directImage,
            'lookup_image_by_id' => $lookupImageById,
            'lookup_image_by_code' => $lookupImageByCode,
        ];
    }

    private function debugFrequentProducts(string $message, array $context = []): void
    {
        if (!config('app.debug')) {
            return;
        }

        Log::debug('[frequent-products] ' . $message, $context);
    }

    private function extractFrequentProductImageCandidate(array $product): ?string
    {
        $candidates = [
            data_get($product, 'image_url'),
            data_get($product, 'image'),
            data_get($product, 'product_image'),
            data_get($product, 'thumbnail'),
            data_get($product, 'thumb'),
            data_get($product, 'product.image_url'),
            data_get($product, 'product.image'),
            data_get($product, 'product.product_image'),
            data_get($product, 'images.0'),
        ];

        foreach ($candidates as $candidate) {
            if ($this->isUsableFrequentProductImage($candidate)) {
                return trim($candidate);
            }
        }

        return null;
    }

    private function formatFrequentProductImageUrl(?string $image): string
    {
        if (!$this->isUsableFrequentProductImage($image)) {
            return asset('images/no_image.png');
        }

        if (preg_match('/^(https?:)?\/\//i', $image) || str_starts_with($image, 'data:')) {
            return $image;
        }

        return 'https://erp.kimdopharma.com/assets/uploads/' . ltrim($image, '/');
    }

    private function isUsableFrequentProductImage(?string $image): bool
    {
        if (!is_string($image) || trim($image) === '') {
            return false;
        }

        return !preg_match('/(?:^|\/)no_image\.png$/i', trim($image));
    }
}
