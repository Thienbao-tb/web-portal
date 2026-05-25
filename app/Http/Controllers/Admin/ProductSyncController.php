<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class ProductSyncController extends Controller
{
    public function syncProducts()
    {
        DB::beginTransaction();

        try {
            $allProducts = [];
            $offset = 0;
            $limit = 50;
            $hasNext = true;

            // Lặp qua tất cả các trang
            do {
                $response = Http::withHeaders([
                    'X-API-KEY' => 'gszjgproqj4nivesvgs4564zjgproqjnivesv'
                ])->get('https://erp.kimdopharma.com/api/products', [
                    'offset' => $offset,
                    'limit' => $limit
                ]);

                if (!$response->successful()) {
                    throw new Exception('Không thể kết nối đến API');
                }

                $result = $response->json();

                if (empty($result['status']) || $result['status'] !== 'success' || empty($result['data'])) {
                    break;
                }

                $allProducts = array_merge($allProducts, $result['data']);

                if (isset($result['pagination'])) {
                    $hasNext = $result['pagination']['has_next'] ?? false;
                    $offset += $limit;
                } else {
                    break;
                }
            } while ($hasNext);

            if (empty($allProducts)) {
                throw new Exception('Không có dữ liệu sản phẩm từ API');
            }

            $count = 0;

            foreach ($allProducts as $product) {
                $productData = [
                    'code'              => $product['code'] ?? null,
                    'name'              => $product['name'] ?? null,
                    'unit'              => $product['unit'] ?? null,
                    'cost'              => $product['cost'] ?? null,
                    'price'             => $product['price'] ?? null,
                    'alert_quantity'    => $product['alert_quantity'] ?? null,
                    'image'             => $product['image'] ?? null,
                    'category_id'       => $product['category_id'] ?? null,
                    'subcategory_id'    => $product['subcategory_id'] ?? null,
                    'cf1'               => $product['cf1'] ?? null,
                    'cf2'               => $product['cf2'] ?? null,
                    'cf3'               => $product['cf3'] ?? null,
                    'cf4'               => $product['cf4'] ?? null,
                    'cf5'               => $product['cf5'] ?? null,
                    'cf6'               => $product['cf6'] ?? null,
                    'quantity'          => $product['quantity'] ?? null,
                    'tax_rate'          => $product['tax_rate'] ?? null,
                    'track_quantity'    => $product['track_quantity'] ?? null,
                    'details'           => $product['details'] ?? null,
                    'warehouse'         => $product['warehouse'] ?? null,
                    'barcode_symbology' => $product['barcode_symbology'] ?? null,
                    'file'              => $product['file'] ?? null,
                    'product_details'   => $product['product_details'] ?? null,
                    'tax_method'        => $product['tax_method'] ?? null,
                    'type'              => $product['type'] ?? null,
                    'supplier1'         => $product['supplier1'] ?? null,
                    'supplier1price'    => $product['supplier1price'] ?? null,
                    'supplier2'         => $product['supplier2'] ?? null,
                    'supplier2price'    => $product['supplier2price'] ?? null,
                    'supplier3'         => $product['supplier3'] ?? null,
                    'supplier3price'    => $product['supplier3price'] ?? null,
                    'supplier4'         => $product['supplier4'] ?? null,
                    'supplier4price'    => $product['supplier4price'] ?? null,
                    'supplier5'         => $product['supplier5'] ?? null,
                    'supplier5price'    => $product['supplier5price'] ?? null,
                    'promotion'         => $product['promotion'] ?? null,
                    'promo_price'       => $product['promo_price'] ?? null,
                    'start_date'        => $product['start_date'] ?? null,
                    'end_date'          => $product['end_date'] ?? null,
                    'supplier1_part_no' => $product['supplier1_part_no'] ?? null,
                    'supplier2_part_no' => $product['supplier2_part_no'] ?? null,
                    'supplier3_part_no' => $product['supplier3_part_no'] ?? null,
                    'supplier4_part_no' => $product['supplier4_part_no'] ?? null,
                    'supplier5_part_no' => $product['supplier5_part_no'] ?? null,
                    'sale_unit'         => $product['sale_unit'] ?? null,
                    'purchase_unit'     => $product['purchase_unit'] ?? null,
                    'brand'             => $product['brand'] ?? null,
                    'gia_si'            => $product['gia_si'] ?? null,
                    'xuatxu'            => $product['xuatxu'] ?? null,
                    'baohanh'           => $product['baohanh'] ?? null,
                    'group_id'          => $product['group_id'] ?? null,
                    'id_woo'            => $product['id_woo'] ?? null,
                    'weight'            => $product['weight'] ?? null,
                    'id_woo_attr'       => $product['id_woo_attr'] ?? null,
                    'vitri'             => $product['vitri'] ?? null,
                    'is_active_tmdt'    => $product['is_active_tmdt'] ?? null,
                    'tmdt_product_id'   => $product['tmdt_product_id'] ?? null,
                    'external_id'       => $product['external_id'] ?? null,
                    'hide'              => $product['hide'] ?? null,
                    'created'           => $product['created'] ?? null,
                    'user_init'         => $product['user_init'] ?? null,
                    'updated'           => $product['updated'] ?? null,
                    'category_name'     => $product['category_name'] ?? null,
                    'category_code'     => $product['category_code'] ?? null,
                    'brand_name'        => $product['brand_name'] ?? null,
                    'brand_code'        => $product['brand_code'] ?? null,
                    'unit_name'         => $product['unit_name'] ?? null,
                    'unit_code'         => $product['unit_code'] ?? null,
                ];

                $productId = $product['id'];

                $exists = DB::table('products')
                    ->where('id', $productId)
                    ->exists();

                if ($exists) {
                    DB::table('products')
                        ->where('id', $productId)
                        ->update($productData);
                } else {
                    $productData['id'] = $productId;
                    DB::table('products')->insert($productData);
                }

                $count++;
            }

            // Xóa sản phẩm không còn tồn tại bên ERP
            $erpIds = array_column($allProducts, 'id');
            $deleted = DB::table('products')
                ->whereNotIn('id', $erpIds)
                ->delete();

            DB::commit();

            $message = "Đồng bộ thành công {$count} sản phẩm.";
            if ($deleted > 0) {
                $message .= " Đã xóa {$deleted} sản phẩm không còn trên ERP.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Đồng bộ thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getProducts(Request $request)
    {
        try {
            $limit = (int) ($request->query('limit', 30));
            $offset = (int) ($request->query('offset', 0));
            $search = $request->query('search');
            $categoryId = $request->query('category_id');
            $brand = $request->query('brand');
            $groupId = $request->query('group_id');
            $type = $request->query('type');
            $priceSort = $request->query('price_sort');

            $query = DB::table('products')->where('is_hidden_app', 1);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('category_name', 'like', "%{$search}%")
                      ->orWhere('brand_name', 'like', "%{$search}%");
                });
            }

            if (!empty($categoryId)) {
                $query->where('category_id', $categoryId);
            }

            if (!empty($brand)) {
                $query->where('brand', $brand);
            }

            if (!empty($groupId)) {
                $query->where('group_id', $groupId);
            }

            if (!empty($type)) {
                $query->where('type', $type);
            }

            $totalRecords = (clone $query)->count();
            $totalPages = (int) ceil($totalRecords / $limit);
            $currentPage = (int) floor($offset / $limit) + 1;

            if (in_array($priceSort, ['asc', 'desc'])) {
                $query->orderBy('price', $priceSort);
            } else {
                $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
            }

            $products = $query->offset($offset)
                ->limit($limit)
                ->get();

            return response()->json([
                'status' => 'success',
                'pagination' => [
                    'total_records' => $totalRecords,
                    'total_pages' => $totalPages,
                    'current_page' => $currentPage,
                    'per_page' => $limit,
                    'offset' => $offset,
                    'has_next' => $currentPage < $totalPages,
                    'has_prev' => $currentPage > 1,
                ],
                'data' => $products,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function index()
    {
        return view('admin.products.index');
    }

    public function getListForAdmin(Request $request)
    {
        $draw = (int) $request->query('draw', 1);
        $start = (int) $request->query('start', 0);
        $length = (int) $request->query('length', 25);
        $searchValue = $request->query('search')['value'] ?? '';
        $orderColumnIndex = $request->query('order')[0]['column'] ?? 2;
        $orderDir = $request->query('order')[0]['dir'] ?? 'asc';

        $columns = ['id', 'category_name', 'name', 'brand_name', 'price', 'unit_name', 'is_hidden_app'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'name';

        $query = DB::table('products');

        // Filter by visibility
        $filterVisibility = $request->query('filter_visibility', '');
        if ($filterVisibility === 'visible') {
            $query->where('is_hidden_app', 1);
        } elseif ($filterVisibility === 'hidden') {
            $query->where('is_hidden_app', 0);
        }

        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                  ->orWhere('code', 'like', "%{$searchValue}%")
                  ->orWhere('category_name', 'like', "%{$searchValue}%")
                  ->orWhere('brand_name', 'like', "%{$searchValue}%");
            });
        }

        $totalRecords = DB::table('products')->count();
        $filteredRecords = $query->count();

        $products = $query->orderBy($orderColumn, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $products,
        ]);
    }

    public function exportProducts(Request $request)
    {
        $columns = $request->get('columns', []);
        if (empty($columns)) {
            $columns = ['code', 'name', 'category_name', 'brand_name', 'price', 'unit_name', 'quantity', 'is_hidden_app'];
        }

        $visibility   = $request->get('visibility', 'all');
        $searchValue  = $request->get('search', '');

        $query = DB::table('products');

        if ($visibility === 'visible') {
            $query->where('is_hidden_app', 1);
        } elseif ($visibility === 'hidden') {
            $query->where('is_hidden_app', 0);
        }

        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                  ->orWhere('code', 'like', "%{$searchValue}%")
                  ->orWhere('category_name', 'like', "%{$searchValue}%")
                  ->orWhere('brand_name', 'like', "%{$searchValue}%");
            });
        }

        $products = $query->orderBy('name')->get();
        $filename = 'Danh_Sach_San_Pham_' . date('Y-m-d-His') . '.xlsx';

        return Excel::download(new ProductsExport($products, $columns), $filename);
    }

    public function toggleAppVisibility(Request $request, $id)
    {
        try {
            $isHiddenApp = (int) $request->input('is_hidden_app', 0);

            DB::table('products')
                ->where('id', $id)
                ->update(['is_hidden_app' => $isHiddenApp]);

            $statusText = $isHiddenApp === 1 ? 'hiện' : 'ẩn';

            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật sản phẩm thành {$statusText} trên app.",
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cập nhật thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getCategories()
    {
        $categories = DB::table('products')
            ->select('category_name', DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN is_hidden_app = 1 THEN 1 ELSE 0 END) as visible_count'))
            ->whereNotNull('category_name')
            ->where('category_name', '!=', '')
            ->groupBy('category_name')
            ->orderBy('category_name')
            ->get();

        return response()->json(['data' => $categories]);
    }

    public function editDetail($id)
    {
        $product = DB::table('products')
            ->select('id', 'code', 'name', 'product_detail')
            ->where('id', $id)
            ->first();

        if (!$product) {
            return redirect()->route('admin.product.index')->with('error', 'Không tìm thấy sản phẩm.');
        }

        return view('admin.products.edit-detail', compact('product'));
    }

    public function updateDetail(Request $request, $id)
    {
        $request->validate([
            'product_detail' => 'nullable|string',
        ]);

        $exists = DB::table('products')->where('id', $id)->exists();
        if (!$exists) {
            return redirect()->route('admin.product.index')->with('error', 'Không tìm thấy sản phẩm.');
        }

        DB::table('products')
            ->where('id', $id)
            ->update([
                'product_detail' => $request->input('product_detail'),
            ]);

        return redirect()->route('admin.product.edit-detail', $id)->with('success', 'Đã cập nhật chi tiết sản phẩm thành công.');
    }

    public function bulkToggleByCategory(Request $request)
    {
        try {
            $categoryNames = $request->input('category_names', []);
            $action = $request->input('action'); // 'show' or 'hide'

            if (empty($categoryNames) || !in_array($action, ['show', 'hide'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ.',
                ], 422);
            }

            $newValue = $action === 'show' ? 1 : 0;

            $affected = DB::table('products')
                ->whereIn('category_name', $categoryNames)
                ->update(['is_hidden_app' => $newValue]);

            $actionText = $action === 'show' ? 'hiện' : 'ẩn';

            return response()->json([
                'success' => true,
                'message' => "Đã {$actionText} {$affected} sản phẩm thuộc nhóm hàng đã chọn.",
                'affected' => $affected,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cập nhật thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function sortOrderIndex()
    {
        $categories = DB::table('products')
            ->select('category_name')
            ->whereNotNull('category_name')
            ->where('category_name', '!=', '')
            ->where('is_hidden_app', 1)
            ->groupBy('category_name')
            ->orderBy('category_name')
            ->pluck('category_name');

        return view('admin.products.sort-order', compact('categories'));
    }

    public function getProductsByCategory(Request $request)
    {
        try {
            $categoryName = $request->query('category_name');

            if (empty($categoryName)) {
                return response()->json(['status' => 'error', 'message' => 'Thiếu tên danh mục'], 422);
            }

            $products = DB::table('products')
                ->where('category_name', $categoryName)
                ->where('is_hidden_app', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->select('id', 'code', 'name', 'price', 'unit_name', 'brand_name', 'sort_order', 'image')
                ->get();

            return response()->json(['status' => 'success', 'data' => $products]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function saveSortOrder(Request $request)
    {
        try {
            $items = $request->input('items', []);

            if (empty($items)) {
                return response()->json(['success' => false, 'message' => 'Không có dữ liệu'], 422);
            }

            DB::beginTransaction();

            foreach ($items as $item) {
                $id = (int) ($item['id'] ?? 0);
                $sortOrder = (int) ($item['sort_order'] ?? 0);

                if ($id > 0) {
                    DB::table('products')
                        ->where('id', $id)
                        ->update(['sort_order' => $sortOrder]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đã lưu thứ tự sắp xếp thành công.',
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Lưu thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }
}
