<?php

namespace App\Services\Products;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService
{
    /**
     * Lấy sản phẩm từ DB
     */
    public function getProductsFromAPI($params = [])
    {
        try {
            $query = DB::table('products')->where('is_hidden_app', 1);

            if (!empty($params['search'])) {
                $search = $params['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('category_name', 'like', "%{$search}%")
                      ->orWhere('brand_name', 'like', "%{$search}%");
                });
            }

            if (!empty($params['category_id'])) {
                $query->where('category_id', $params['category_id']);
            }

            // Đếm tổng trước khi phân trang
            $totalRecords = (clone $query)->count();

            // Phân trang
            $offset = $params['offset'] ?? 0;
            $limit = $params['per_page'] ?? 20;

            $products = $query->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->map(function ($item) {
                    return (array) $item;
                })
                ->toArray();

            $totalPages = (int) ceil($totalRecords / $limit);
            $currentPage = (int) floor($offset / $limit) + 1;

            return [
                'success' => true,
                'data' => $products,
                'pagination' => [
                    'total_records' => $totalRecords,
                    'total_pages' => $totalPages,
                    'current_page' => $currentPage,
                    'per_page' => $limit,
                    'offset' => $offset,
                    'has_next' => $currentPage < $totalPages,
                    'has_prev' => $currentPage > 1,
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Product DB Error: ' . $e->getMessage());

            return [
                'success' => false,
                'data' => [],
                'pagination' => [],
                'error' => $e->getMessage()
            ];
        }
    }



    /**
     * Tìm kiếm sản phẩm
     */
    public function searchProducts($query)
    {
        try {
            $products = DB::table('products')
                ->where('is_hidden_app', 1)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('code', 'like', "%{$query}%");
                })
                ->limit(100)
                ->get()
                ->map(function ($item) {
                    return (array) $item;
                })
                ->toArray();

            return [
                'success' => true,
                'data' => $products,
                'total' => count($products)
            ];
        } catch (\Exception $e) {
            Log::error('Product Search Error: ' . $e->getMessage());

            return [
                'success' => false,
                'data' => [],
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Lấy sản phẩm theo ID
     */
    public function getProductById($id)
    {
        try {
            $product = DB::table('products')->where('id', $id)->first();

            if ($product) {
                return [
                    'success' => true,
                    'data' => (array) $product
                ];
            }

            return [
                'success' => false,
                'error' => 'Product not found'
            ];
        } catch (\Exception $e) {
            Log::error('Get Product By ID Error: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Transform product data cho public page (hiển thị giá)
     */
    public function transformProductForPublic($product)
    {
        // Lấy tồn kho từ quantity
        $totalStock = floatval($product['quantity'] ?? 0);

        // Xác định trạng thái tồn kho
        $stockStatus = $this->getStockStatus($totalStock);

        // Parse price
        $price = $this->parsePrice($product['price']);

        return [
            'id' => $product['id'],
            'code' => $product['code'],
            'name' => $product['name'],
            'image' => $product['image'] ?? 'no_image.png',
            'unit_name' => $product['unit_name'] ?? 'Hộp',
            'stock_status' => $stockStatus,
            'stock_badge' => $this->getStockBadge($stockStatus),
            'category_id' => $product['category_id'],
            'category_name' => $product['category_name'] ?? 'Khác',
            'category_badge' => $this->getCategoryBadge($product['category_id']),
            'brand_name' => $product['brand_name'] ?? '',
            // Hiển thị giá cho public
            'show_price' => true,
            'price' => $this->formatPrice($price),
            'price_number' => $price,
            'total_stock' => $totalStock,
        ];
    }

    /**
     * Transform product data cho user page (hiển thị đầy đủ)
     */
    public function transformProductForUser($product)
    {
        // Lấy tồn kho từ quantity
        $totalStock = floatval($product['quantity'] ?? 0);

        // Xác định trạng thái tồn kho
        $stockStatus = $this->getStockStatus($totalStock);

        // Parse price
        $price = $this->parsePrice($product['price']);
        $hasDiscount = $price > 0;
        $originalPrice = $hasDiscount ? $price * 1.15 : 0;

        return [
            'id' => $product['id'],
            'code' => $product['code'],
            'name' => $product['name'],
            'image' => $product['image'] ?? 'no_image.png',
            'unit_name' => $product['unit_name'] ?? 'Hộp',
            'stock_status' => $stockStatus,
            'stock_badge' => $this->getStockBadge($stockStatus),
            'category_id' => $product['category_id'],
            'category_name' => $product['category_name'] ?? 'Khác',
            'category_badge' => $this->getCategoryBadge($product['category_id']),
            'brand_name' => $product['brand_name'] ?? '',
            'show_price' => true,
            'price' => $this->formatPrice($price),
            'original_price' => $this->formatPrice($originalPrice),
            'price_number' => $price,
            'has_discount' => $hasDiscount && $price > 0,
            'discount_percent' => $hasDiscount && $price > 0 ? 15 : 0,
            'total_stock' => $totalStock,
            'description' => $this->getProductDescription($product),
        ];
    }

    /**
     * Parse price từ string sang number
     */
    private function parsePrice($price)
    {
        // Xử lý các trường hợp: ".00", "0.00", "100.00", null, empty
        if (empty($price) || $price === null) {
            return 0;
        }

        // Loại bỏ ký tự không phải số và dấu chấm
        $cleaned = preg_replace('/[^\d.]/', '', $price);

        return floatval($cleaned);
    }

    /**
     * Xác định trạng thái tồn kho
     */
    private function getStockStatus($stock)
    {
        if ($stock == 0) return 'out_of_stock';
        if ($stock < 200) return 'low_stock';
        return 'in_stock';
    }

    /**
     * Lấy badge HTML cho trạng thái tồn kho
     */
    private function getStockBadge($status)
    {
        $badges = [
            'in_stock' => [
                'class' => 'bg-success-subtle text-success',
                'icon' => 'fa-check-circle',
                'text' => 'Còn hàng'
            ],
            'low_stock' => [
                'class' => 'bg-warning-subtle text-warning',
                'icon' => 'fa-exclamation-circle',
                'text' => 'Sắp hết'
            ],
            'out_of_stock' => [
                'class' => 'bg-danger-subtle text-danger',
                'icon' => 'fa-times-circle',
                'text' => 'Hết hàng'
            ]
        ];

        return $badges[$status] ?? $badges['out_of_stock'];
    }

    /**
     * Lấy tên danh mục từ ID
     */
    private function getCategoryName($typeId)
    {
        $categories = [
            '1' => 'Thuốc kê đơn',
            '2' => 'Thuốc không kê đơn',
            '3' => 'Thực phẩm chức năng',
            '4' => 'Vitamin & Khoáng chất',
            '5' => 'Thuốc giảm đau',
        ];

        return $categories[$typeId] ?? 'Khác';
    }

    /**
     * Lấy badge cho danh mục
     */
    private function getCategoryBadge($typeId)
    {
        $badges = [
            '1' => ['class' => 'bg-danger-subtle text-danger', 'icon' => 'fa-gift'],
            '2' => ['class' => 'bg-info-subtle text-info', 'icon' => 'fa-pills'],
            '3' => ['class' => 'bg-success-subtle text-success', 'icon' => 'fa-leaf'],
            '4' => ['class' => 'bg-warning-subtle text-warning', 'icon' => 'fa-first-aid'],
            '5' => ['class' => 'bg-primary-subtle text-primary', 'icon' => 'fa-capsules'],
        ];

        return $badges[strval($typeId)] ?? ['class' => 'bg-secondary-subtle text-secondary', 'icon' => 'fa-box'];
    }

    /**
     * Format giá tiền
     */
    private function formatPrice($price)
    {
        $numPrice = floatval($price);

        // Nếu giá = 0 hoặc null thì hiển thị "Liên hệ"
        if ($numPrice <= 0) {
            return '0đ';
        }

        return number_format($numPrice, 0, ',', '.') . 'đ';
    }

    /**
     * Tạo mô tả sản phẩm
     */
    private function getProductDescription($product)
    {
        $conditions = [];

        if (!empty($product['storage_temperature_min'])) {
            $conditions[] = "Nhiệt độ: {$product['storage_temperature_min']}°C - {$product['storage_temperature_max']}°C";
        }

        if (!empty($product['special_conditions'])) {
            $conditions[] = $product['special_conditions'];
        }

        return implode(' | ', $conditions) ?: 'Sản phẩm chất lượng cao';
    }
}
