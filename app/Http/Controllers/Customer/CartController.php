<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{

    public function view()
    {
        return view('customer.cart.index');
    }
    /**
     * Helper: Lấy customer_id từ user đăng nhập
     */
    private function getCustomerId()
    {
        $user = Auth::user();

        if (!$user || !$user->id) {
            abort(403, 'Vui lòng đăng nhập để tiếp tục');
        }

        return $user->id;
    }

    /**
     * API: Lấy giỏ hàng hiện tại với chi tiết items (JSON response)
     */
    public function getCart(Request $request)
    {
        try {
            Log::info('CartController::getCart called', [
                'user_id' => Auth::id(),
                'has_user' => Auth::check()
            ]);

            $customerId = $this->getCustomerId();

            Log::info('Customer ID obtained', ['customer_id' => $customerId]);

            $cart = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'active')
                ->first();

            Log::info('Existing cart check', ['cart_found' => $cart !== null]);

            if (!$cart) {
                Log::info('Creating new cart for customer', ['customer_id' => $customerId]);

                $cartId = DB::table('carts')->insertGetId([
                    'customer_id' => $customerId,
                    'status' => 'active',
                    'total_price' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Log::info('New cart created', ['cart_id' => $cartId]);

                $cart = DB::table('carts')->where('id', $cartId)->first();
            }

            $items = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->get();

            $totalSelectedPrice = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->sum('subtotal');

            $selectedItemCount = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'cart' => $cart,
                    'items' => $items,
                    'item_count' => $items->count(),
                    'selected_item_count' => $selectedItemCount,
                    'total_selected_price' => $totalSelectedPrice ?? 0,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Cart API error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Lấy tổng số lượng items trong giỏ (JSON response)
     */
    public function getCartCount()
    {
        try {
            $customerId = $this->getCustomerId();

            $count = DB::table('cart_items')
                ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
                ->where('carts.customer_id', $customerId)
                ->where('carts.status', 'active')
                ->count();

            return response()->json([
                'success' => true,
                'data' => ['count' => $count ?? 0]
            ]);
        } catch (\Exception $e) {
            Log::error('Get cart count error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cart count',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hiển thị trang giỏ hàng (View - for web page)
     */
    public function index()
    {
        try {
            $customerId = $this->getCustomerId();

            // Lấy cart active
            $cart = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'active')
                ->first();

            // Nếu chưa có cart, tạo mới
            if (!$cart) {
                $cartId = DB::table('carts')->insertGetId([
                    'customer_id' => $customerId,
                    'status' => 'active',
                    'total_price' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $cart = DB::table('carts')->where('id', $cartId)->first();
            }

            // Lấy danh sách items trong cart
            $items = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->get();

            // Tính tổng tiền các items được selected
            $totalSelectedPrice = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->sum('subtotal');

            // Đếm số items được selected
            $selectedItemCount = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->count();

            // Format giá tiền
            $items = $items->map(function ($item) {
                $item->formatted_price = number_format($item->price, 0, ',', '.') . 'đ';
                $item->formatted_subtotal = number_format($item->subtotal, 0, ',', '.') . 'đ';
                return $item;
            });

            return view('customer.cart.index', [
                'cart' => $cart,
                'items' => $items,
                'itemCount' => $items->count(),
                'selectedItemCount' => $selectedItemCount,
                'totalSelectedPrice' => $totalSelectedPrice ?? 0,
                'formattedTotal' => number_format($totalSelectedPrice ?? 0, 0, ',', '.') . 'đ',
            ]);
        } catch (\Exception $e) {
            Log::error('Cart page error: ' . $e->getMessage());
            return view('customer.cart.index', [
                'error' => 'Không thể tải giỏ hàng. Vui lòng thử lại sau.',
                'cart' => null,
                'items' => collect([]),
                'itemCount' => 0,
                'selectedItemCount' => 0,
                'totalSelectedPrice' => 0,
                'formattedTotal' => '0đ',
            ]);
        }
    }

    /**
     * Thêm sản phẩm vào giỏ hàng (API - trả về JSON)
     */
    public function addItem(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|integer',
                'product_name' => 'required|string|max:255',
                'product_code' => 'nullable|string|max:100',
                'quantity' => 'nullable|integer|min:1|max:9999',
                'price' => 'required|numeric|min:0|max:999999999',
                'unit_name' => 'nullable|string|max:50',
            ]);

            $customerId = $this->getCustomerId();
            $quantity = $request->quantity ?? 1;
            $price = $request->price;
            $productName = $request->product_name;
            $productCode = $request->product_code;
            $unitName = $request->unit_name;

            DB::transaction(function () use ($customerId, $request, $quantity, $price, $productName, $productCode, $unitName) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    $cartId = DB::table('carts')->insertGetId([
                        'customer_id' => $customerId,
                        'status' => 'active',
                        'total_price' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $cart = DB::table('carts')->where('id', $cartId)->first();
                }

                $item = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->where('product_id', $request->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($item) {
                    $newQty = $item->quantity + $quantity;

                    if ($newQty > 9999) {
                        throw new \Exception('Số lượng vượt quá giới hạn cho phép (9999)');
                    }

                    DB::table('cart_items')
                        ->where('id', $item->id)
                        ->update([
                            'quantity' => $newQty,
                            'price' => $price,
                            'product_name' => $productName,
                            'product_code' => $productCode,
                            'unit_name' => $unitName,
                            'subtotal' => $newQty * $price,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('cart_items')->insert([
                        'cart_id' => $cart->id,
                        'product_id' => $request->product_id,
                        'product_name' => $productName,
                        'product_code' => $productCode,
                        'unit_name' => $unitName,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $quantity * $price,
                        'is_selected' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $this->updateCartTotal($cart->id);
            });

            $this->updateCartBadge($customerId);

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Add to cart error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể thêm sản phẩm. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật số lượng sản phẩm
     */
    public function updateItem(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1|max:9999',
            ]);

            $customerId = $this->getCustomerId();
            $quantity = $request->quantity;

            DB::transaction(function () use ($id, $customerId, $quantity) {
                $item = DB::table('cart_items')
                    ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
                    ->where('cart_items.id', $id)
                    ->where('carts.customer_id', $customerId)
                    ->where('carts.status', 'active')
                    ->select('cart_items.*')
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    throw new \Exception('Không tìm thấy sản phẩm trong giỏ hàng');
                }

                $subtotal = $quantity * $item->price;

                if ($subtotal > 999999999999) {
                    throw new \Exception('Tổng tiền vượt quá giới hạn cho phép');
                }

                DB::table('cart_items')
                    ->where('id', $item->id)
                    ->update([
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                        'updated_at' => now(),
                    ]);

                $this->updateCartTotal($item->cart_id);
            });

            $this->updateCartBadge($customerId);

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật số lượng'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Update cart item error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function removeItem($id)
    {
        try {
            $customerId = $this->getCustomerId();

            DB::transaction(function () use ($id, $customerId) {
                $item = DB::table('cart_items')
                    ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
                    ->where('cart_items.id', $id)
                    ->where('carts.customer_id', $customerId)
                    ->where('carts.status', 'active')
                    ->select('cart_items.*')
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    throw new \Exception('Không tìm thấy sản phẩm trong giỏ hàng');
                }

                DB::table('cart_items')->where('id', $item->id)->delete();
                $this->updateCartTotal($item->cart_id);
            });

            $this->updateCartBadge($customerId);

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng'
            ]);
        } catch (\Exception $e) {
            Log::error('Remove cart item error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa sản phẩm. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clearCart()
    {
        try {
            $customerId = $this->getCustomerId();

            DB::transaction(function () use ($customerId) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if ($cart) {
                    DB::table('cart_items')
                        ->where('cart_id', $cart->id)
                        ->delete();

                    DB::table('carts')
                        ->where('id', $cart->id)
                        ->update([
                            'total_price' => 0,
                            'updated_at' => now()
                        ]);
                }
            });

            $this->updateCartBadge($customerId);

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa toàn bộ giỏ hàng'
            ]);
        } catch (\Exception $e) {
            Log::error('Clear cart error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa giỏ hàng. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle selection của một item
     */
    public function toggleSelection(Request $request, $id)
    {
        try {
            $request->validate([
                'is_selected' => 'required|boolean',
            ]);

            $customerId = $this->getCustomerId();
            $isSelected = $request->is_selected;

            DB::transaction(function () use ($id, $customerId, $isSelected) {
                $item = DB::table('cart_items')
                    ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
                    ->where('cart_items.id', $id)
                    ->where('carts.customer_id', $customerId)
                    ->where('carts.status', 'active')
                    ->select('cart_items.*')
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    throw new \Exception('Không tìm thấy sản phẩm trong giỏ hàng');
                }

                DB::table('cart_items')
                    ->where('id', $item->id)
                    ->update([
                        'is_selected' => $isSelected,
                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật lựa chọn'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Toggle selection error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle selection của tất cả items trong giỏ hàng
     */
    public function toggleAllSelection(Request $request)
    {
        try {
            $request->validate([
                'is_selected' => 'required|boolean',
            ]);

            $customerId = $this->getCustomerId();
            $isSelected = $request->is_selected;

            DB::transaction(function () use ($customerId, $isSelected) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    throw new \Exception('Không tìm thấy giỏ hàng');
                }

                DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->update([
                        'is_selected' => $isSelected,
                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật lựa chọn tất cả sản phẩm'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Toggle all selection error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Checkout - Tạo đơn hàng từ giỏ hàng
     */
    public function checkout()
    {
        try {
            $customerId = $this->getCustomerId();
            $newCartId = null;

            DB::transaction(function () use ($customerId, &$newCartId) {
                $activeCart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$activeCart) {
                    throw new \Exception('Không tìm thấy giỏ hàng');
                }

                $selectedItems = DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->where('is_selected', true)
                    ->lockForUpdate()
                    ->get();

                if ($selectedItems->isEmpty()) {
                    throw new \Exception('Vui lòng chọn ít nhất một sản phẩm để thanh toán');
                }

                $totalSelectedPrice = $selectedItems->sum('subtotal');

                if ($totalSelectedPrice > 999999999999) {
                    throw new \Exception('Tổng tiền vượt quá giới hạn cho phép');
                }

                // Tạo cart mới với status 'checked_out'
                $newCartId = DB::table('carts')->insertGetId([
                    'customer_id' => $customerId,
                    'status' => 'checked_out',
                    'total_price' => $totalSelectedPrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Copy selected items sang cart mới
                $insertData = [];
                foreach ($selectedItems as $item) {
                    $insertData[] = [
                        'cart_id' => $newCartId,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product_name,
                        'product_code' => $item->product_code ?? null,
                        'unit_name' => $item->unit_name,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'subtotal' => $item->subtotal,
                        'is_selected' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                DB::table('cart_items')->insert($insertData);

                // Xóa selected items khỏi cart active
                DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->where('is_selected', true)
                    ->delete();

                // Kiểm tra còn items nào không
                $remainingItems = DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->count();

                if ($remainingItems === 0) {
                    DB::table('carts')->where('id', $activeCart->id)->delete();
                } else {
                    $this->updateCartTotal($activeCart->id);
                }
            });

            $this->updateCartBadge($customerId);

            return response()->json([
                'success' => true,
                'message' => 'Đặt hàng thành công! Đơn hàng của bạn đang được xử lý.',
                'data' => ['cart_id' => $newCartId]
            ]);
        } catch (\Exception $e) {
            Log::error('Checkout error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể đặt hàng. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xem lịch sử đơn hàng đã checkout
     */
    public function checkoutHistory()
    {
        try {
            $customerId = $this->getCustomerId();

            $carts = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'checked_out')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Lấy items cho mỗi cart
            $cartsWithItems = $carts->map(function ($cart) {
                $items = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->get();

                return [
                    'cart' => $cart,
                    'items' => $items,
                    'item_count' => $items->count(),
                    'formatted_total' => number_format($cart->total_price, 0, ',', '.') . 'đ',
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $cartsWithItems
            ]);
        } catch (\Exception $e) {
            Log::error('Checkout history error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể tải lịch sử đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Cập nhật tổng tiền giỏ hàng
     */
    private function updateCartTotal($cartId)
    {
        $total = DB::table('cart_items')
            ->where('cart_id', $cartId)
            ->sum('subtotal');

        DB::table('carts')
            ->where('id', $cartId)
            ->update([
                'total_price' => $total ?? 0,
                'updated_at' => now()
            ]);
    }

    /**
     * Helper: Cập nhật cart badge count vào session
     */
    private function updateCartBadge($customerId)
    {
        $count = DB::table('cart_items')
            ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
            ->where('carts.customer_id', $customerId)
            ->where('carts.status', 'active')
            ->count();

        session()->put('cart_count', $count);
    }

    /**
     * Helper: Lấy cart count từ session hoặc database (Static method for views)
     */
    public static function getCartBadgeCount($customerId = null)
    {
        // Nếu có trong session, return luôn
        if (session()->has('cart_count')) {
            return session('cart_count');
        }

        // Nếu không có customerId, return 0
        if (!$customerId) {
            return 0;
        }

        // Query từ database và lưu vào session
        $count = DB::table('cart_items')
            ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
            ->where('carts.customer_id', $customerId)
            ->where('carts.status', 'active')
            ->count();

        session()->put('cart_count', $count);
        return $count;
    }
}
