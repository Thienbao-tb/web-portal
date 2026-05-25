<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Products\ProductService;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    /**
     * Trang sản phẩm cho public (landing page)
     * Route: GET /products
     */
    public function publicIndex(Request $request)
    {
        try {
            $perPage = 30;
            $currentPage = $request->get('page', 1);

            // Tính offset dựa trên page và per_page
            $offset = ($currentPage - 1) * $perPage;

            // Gọi API với pagination
            $result = $this->productService->getProductsFromAPI([
                'offset' => $offset,
                'per_page' => $perPage,
                'category_id' => $request->get('category_id'),
                'search' => $request->get('search'),
            ]);

            if ($result['success']) {
                // Transform sản phẩm
                $products = collect($result['data'])
                    ->map(function ($product) {
                        return $this->productService->transformProductForPublic($product);
                    });

                // SẮP XẾP theo tồn kho
                $products = $this->sortByStockStatus($products);

                $pagination = $result['pagination'];

                return view('public.products', [
                    'products' => $products,
                    'total' => $pagination['total_records'] ?? 0,
                    'currentPage' => $pagination['current_page'] ?? 1,
                    'perPage' => $pagination['per_page'] ?? 12,
                    'totalPages' => $pagination['total_pages'] ?? 1,
                    'hasNext' => $pagination['has_next'] ?? false,
                    'hasPrev' => $pagination['has_prev'] ?? false,
                    'filters' => [
                        'category_id' => $request->get('category_id'),
                        'search' => $request->get('search'),
                    ]
                ]);
            }

            return view('public.products', [
                'products' => collect([]),
                'total' => 0,
                'currentPage' => 1,
                'perPage' => 12,
                'totalPages' => 1,
                'hasNext' => false,
                'hasPrev' => false,
                'filters' => [],
                'error' => $result['error'] ?? 'Không thể tải dữ liệu sản phẩm'
            ]);
        } catch (\Exception $e) {
            return view('public.products', [
                'products' => collect([]),
                'total' => 0,
                'currentPage' => 1,
                'perPage' => 12,
                'totalPages' => 1,
                'hasNext' => false,
                'hasPrev' => false,
                'filters' => [],
                'error' => 'Lỗi kết nối API: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Chi tiết sản phẩm cho public
     * Route: GET /products/{id}
     */
    public function publicShow($id)
    {
        try {
            $result = $this->productService->getProductById($id);

            if ($result['success']) {
                $product = $this->productService->transformProductForPublic($result['data']);

                return view('public.products.show', [
                    'product' => $product,
                    'relatedProducts' => $this->getRelatedProducts($product['category_id'] ?? null, $id),
                ]);
            }

            return redirect()->route('public.products.index')
                ->with('error', 'Không tìm thấy sản phẩm');
        } catch (\Exception $e) {
            return redirect()->route('public.products.index')
                ->with('error', 'Lỗi khi tải sản phẩm');
        }
    }

    /**
     * ============================================
     * AUTHENTICATED METHODS (Login required)
     * ============================================
     */

    /**
     * Trang sản phẩm cho user đã đăng nhập (Customer)
     * Route: GET /customer/products
     */
    public function index(Request $request)
    {
        try {
            $perPage = 12;
            $currentPage = $request->get('page', 1);
            $priceSort = $request->get('price_sort');

            // Nếu có sắp xếp theo giá, cần fetch toàn bộ dữ liệu để sort đúng
            if (in_array($priceSort, ['asc', 'desc'])) {
                // Fetch all data without pagination
                $result = $this->productService->getProductsFromAPI([
                    'category_id' => $request->get('category_id'),
                    'search' => $request->get('search'),
                    'per_page' => 9999, // Get all
                ]);

                if ($result['success']) {
                    // Transform tất cả sản phẩm
                    $allProducts = collect($result['data'])
                        ->map(function ($product) {
                            return $this->productService->transformProductForUser($product);
                        });

                    // SẮP XẾP theo tồn kho
                    $allProducts = $this->sortByStockStatus($allProducts);

                    // SẮP XẾP theo giá
                    $allProducts = $this->sortByPrice($allProducts, $priceSort);

                    // Tự phân trang
                    $total = $allProducts->count();
                    $products = $allProducts->slice(($currentPage - 1) * $perPage, $perPage)->values();

                    return view('customer.products.index', [
                        'products' => $products,
                        'total' => $total,
                        'currentPage' => (int) $currentPage,
                        'perPage' => $perPage,
                        'totalPages' => (int) ceil($total / $perPage),
                        'hasNext' => $currentPage < ceil($total / $perPage),
                        'hasPrev' => $currentPage > 1,
                        'filters' => [
                            'category_id' => $request->get('category_id'),
                            'search' => $request->get('search'),
                            'stock_status' => $request->get('stock_status'),
                            'sort_by' => $request->get('sort_by', 'name'),
                            'order' => $request->get('order', 'asc'),
                        ]
                    ]);
                }
            }

            // Không có price sort - dùng pagination bình thường
            $offset = ($currentPage - 1) * $perPage;

            // Gọi API với pagination
            $result = $this->productService->getProductsFromAPI([
                'offset' => $offset,
                'per_page' => $perPage,
                'category_id' => $request->get('category_id'),
                'search' => $request->get('search'),
            ]);

            if ($result['success']) {
                // Transform sản phẩm
                $products = collect($result['data'])
                    ->map(function ($product) {
                        return $this->productService->transformProductForUser($product);
                    });

                // SẮP XẾP theo tồn kho
                $products = $this->sortByStockStatus($products);

                $pagination = $result['pagination'];

                return view('customer.products.index', [
                    'products' => $products,
                    'total' => $pagination['total_records'] ?? 0,
                    'currentPage' => $pagination['current_page'] ?? 1,
                    'perPage' => $pagination['per_page'] ?? 12,
                    'totalPages' => $pagination['total_pages'] ?? 1,
                    'hasNext' => $pagination['has_next'] ?? false,
                    'hasPrev' => $pagination['has_prev'] ?? false,
                    'filters' => [
                        'category_id' => $request->get('category_id'),
                        'search' => $request->get('search'),
                        'stock_status' => $request->get('stock_status'),
                        'sort_by' => $request->get('sort_by', 'name'),
                        'order' => $request->get('order', 'asc'),
                    ]
                ]);
            }

            return view('customer.products.index', [
                'products' => collect([]),
                'total' => 0,
                'currentPage' => 1,
                'perPage' => 12,
                'totalPages' => 1,
                'hasNext' => false,
                'hasPrev' => false,
                'categories' => [],
                'filters' => [],
                'error' => $result['error'] ?? 'Không thể tải dữ liệu sản phẩm'
            ]);
        } catch (\Exception $e) {
            return view('customer.products.index', [
                'products' => collect([]),
                'total' => 0,
                'currentPage' => 1,
                'perPage' => 12,
                'totalPages' => 1,
                'hasNext' => false,
                'hasPrev' => false,
                'categories' => [],
                'filters' => [],
                'error' => 'Lỗi kết nối API: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API endpoint để lấy chi tiết sản phẩm (cho authenticated user)
     * Route: GET /customer/products/{id}
     */
    public function show($id)
    {
        try {
            $result = $this->productService->getProductById($id);

            if ($result['success']) {
                $product = $this->productService->transformProductForUser($result['data']);

                return response()->json([
                    'success' => true,
                    'data' => $product
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API endpoint để lấy danh sách sản phẩm (AJAX)
     * Route: GET /customer/products/api/list
     */
    public function getProducts(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 12);
            $currentPage = $request->get('page', 1);
            $priceSort = $request->get('price_sort');

            // Nếu có sắp xếp theo giá, cần fetch toàn bộ dữ liệu để sort đúng
            if (in_array($priceSort, ['asc', 'desc'])) {
                // Fetch all data without pagination
                $result = $this->productService->getProductsFromAPI([
                    'category_id' => $request->get('category_id'),
                    'search' => $request->get('search'),
                    'per_page' => 9999, // Get all
                ]);

                if ($result['success']) {
                    // Transform tất cả sản phẩm
                    $allProducts = collect($result['data'])
                        ->map(function ($product) {
                            return $this->productService->transformProductForUser($product);
                        });

                    // SẮP XẾP theo tồn kho
                    $allProducts = $this->sortByStockStatus($allProducts);

                    // SẮP XẾP theo giá
                    $allProducts = $this->sortByPrice($allProducts, $priceSort);

                    // Tự phân trang
                    $total = $allProducts->count();
                    $products = $allProducts->slice(($currentPage - 1) * $perPage, $perPage)->values();

                    return response()->json([
                        'success' => true,
                        'data' => $products,
                        'pagination' => [
                            'total_records' => $total,
                            'current_page' => (int) $currentPage,
                            'per_page' => $perPage,
                            'total_pages' => (int) ceil($total / $perPage),
                            'has_next' => $currentPage < ceil($total / $perPage),
                            'has_prev' => $currentPage > 1,
                        ]
                    ]);
                }
            }

            // Không có price sort - dùng pagination bình thường
            $offset = ($currentPage - 1) * $perPage;

            // Gọi API với pagination
            $result = $this->productService->getProductsFromAPI([
                'offset' => $offset,
                'per_page' => $perPage,
                'category_id' => $request->get('category_id'),
                'search' => $request->get('search'),
            ]);

            if ($result['success']) {
                // Transform và sắp xếp
                $products = collect($result['data'])
                    ->map(function ($product) {
                        return $this->productService->transformProductForUser($product);
                    });

                $products = $this->sortByStockStatus($products);
                $pagination = $result['pagination'];

                return response()->json([
                    'success' => true,
                    'data' => $products->values(),
                    'pagination' => [
                        'total_records' => $pagination['total_records'] ?? 0,
                        'current_page' => $pagination['current_page'] ?? 1,
                        'per_page' => $pagination['per_page'] ?? 12,
                        'total_pages' => $pagination['total_pages'] ?? 1,
                        'has_next' => $pagination['has_next'] ?? false,
                        'has_prev' => $pagination['has_prev'] ?? false,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $result['error'] ?? 'Không thể tải dữ liệu sản phẩm'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Lỗi kết nối API'
            ], 500);
        }
    }

    /**
     * Tìm kiếm sản phẩm
     * Route: POST /customer/products/search
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2'
        ]);

        try {
            $result = $this->productService->searchProducts($request->query);

            if ($result['success']) {
                $products = collect($result['data'])
                    ->map(function ($product) {
                        return $this->productService->transformProductForUser($product);
                    });

                // SẮP XẾP CUỐI CÙNG
                $products = $this->sortByStockStatus($products);

                return response()->json([
                    'success' => true,
                    'data' => $products,
                    'total' => count($products)
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Không tìm thấy sản phẩm'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ============================================
     * HELPER METHODS
     * ============================================
     */

    /**
     * Sắp xếp sản phẩm theo trạng thái tồn kho
     * Priority: in_stock (0) > low_stock (1) > out_of_stock (2)
     */
    private function sortByStockStatus($products)
    {
        return $products->sort(function ($a, $b) {
            $priority = [
                'in_stock' => 0,
                'low_stock' => 1,
                'out_of_stock' => 2
            ];

            $priorityA = $priority[$a['stock_status']] ?? 3;
            $priorityB = $priority[$b['stock_status']] ?? 3;

            return $priorityA <=> $priorityB;
        })->values();
    }

    /**
     * Sắp xếp sản phẩm theo giá
     */
    private function sortByPrice($products, $order = 'asc')
    {
        return $products->sort(function ($a, $b) use ($order) {
            $priceA = $a['price_number'] ?? 0;
            $priceB = $b['price_number'] ?? 0;

            if ($order === 'desc') {
                return $priceB <=> $priceA;
            }

            return $priceA <=> $priceB;
        })->values();
    }

    /**
     * Lấy sản phẩm liên quan
     */
    private function getRelatedProducts($categoryId, $excludeId, $limit = 4)
    {
        if (!$categoryId) {
            return collect([]);
        }

        try {
            $result = $this->productService->getProductsFromAPI([
                'category' => $categoryId,
                'per_page' => $limit + 1,
            ]);

            if ($result['success']) {
                $products = collect($result['data'])
                    ->filter(fn($p) => $p['id'] != $excludeId)
                    ->take($limit)
                    ->map(fn($p) => $this->productService->transformProductForPublic($p));

                // SẮP XẾP CUỐI CÙNG
                return $this->sortByStockStatus($products);
            }
        } catch (\Exception $e) {
            // Silent fail for related products
        }

        return collect([]);
    }

    /**
     * API: Lấy danh sách sản phẩm cho modal chọn sản phẩm
     */
    public function getProductsApi(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 12);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;

            $params = [
                'offset' => $offset,
                'per_page' => $perPage,
            ];

            if ($request->filled('warehouse_id')) {
                $params['warehouse_id'] = $request->get('warehouse_id');
            }

            if ($request->filled('search')) {
                $params['search'] = $request->get('search');
            }

            if ($request->filled('category_id')) {
                $params['category_id'] = $request->get('category_id');
            }

            $result = $this->productService->getProductsFromAPI($params);

            if ($result['success']) {
                $products = collect($result['data'])
                    ->map(function ($product) {
                        return [
                            'id' => $product['id'],
                            'code' => $product['code'] ?? '',
                            'name' => $product['name'] ?? '',
                            'unit_name' => $product['unit_name'] ?? '',
                            'price' => $product['price'] ?? 0,
                            'total_stock' => $product['total_stock'] ?? 0,
                            'category_id' => $product['category_id'] ?? null,
                            'brand_name' => $product['brand_name'] ?? '',
                        ];
                    });

                return response()->json([
                    'success' => true,
                    'data' => $products,
                    'pagination' => $result['pagination']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['error'] ?? 'Không thể tải danh sách sản phẩm'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}
