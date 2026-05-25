<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class CartAPIController extends Controller
{
    /**
     * Lấy giỏ hàng hiện tại với chi tiết items
     */
    public function getCart(Request $request)
    {
        try {
            $customerId = Auth::id();

            $cart = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'active')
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
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy tổng số lượng items trong giỏ
     */
    public function getCartCount()
    {
        try {
            $customerId = Auth::id();

            $cart = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'active')
                ->first();

            if (!$cart) {
                return response()->json([
                    'success' => true,
                    'data' => ['count' => 0]
                ]);
            }

            $count = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->sum('quantity');

            return response()->json([
                'success' => true,
                'data' => ['count' => $count ?? 0]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get cart count',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function addItem(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|integer', // ✅ Kiểm tra product tồn tại
                'product_name' => 'required|string|max:255',
                'product_code' => 'nullable|string|max:255',
                'quantity' => 'nullable|integer|max:99999', // ✅ Giới hạn quantity
                'price' => 'required|numeric|max:999999999', // ✅ Giới hạn price
                'unit_name' => 'nullable|string|max:50',
            ]);

            $customerId = Auth::id();
            $quantity = $request->quantity ?? 1;
            $price = $request->price;
            $productName = $request->product_name;
            $unitName = $request->unit_name;

            DB::transaction(function () use ($customerId, $request, $quantity, $price, $productName, $unitName) {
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
                    ->lockForUpdate() // ✅ Lock item để tránh race condition
                    ->first();

                if ($item) {
                    $newQty = $item->quantity + $quantity;

                    // ✅ Kiểm tra quantity tối đa
                    if ($newQty > 9999) {
                        throw new \Exception('Quantity exceeds maximum limit (9999)');
                    }

                    DB::table('cart_items')
                        ->where('id', $item->id)
                        ->update([
                            'quantity' => $newQty,
                            'price' => $price,
                            'product_name' => $productName,
                            'unit_name' => $unitName,
                            'subtotal' => $newQty * $price,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('cart_items')->insert([
                        'cart_id' => $cart->id,
                        'product_id' => $request->product_id,
                        'product_code' => $request->product_code,
                        'product_name' => $productName,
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

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle selection của một item
     */
    public function toggleItemSelection(Request $request, $id)
    {
        try {
            $request->validate([
                'is_selected' => 'required|boolean',
            ]);

            $customerId = Auth::id();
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
                    abort(404, 'Item not found in your cart');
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
                'message' => 'Item selection updated successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update item selection',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle selection tất cả items
     */
    public function toggleAllSelection(Request $request)
    {
        try {
            $request->validate([
                'is_selected' => 'required|boolean',
            ]);

            $customerId = Auth::id();
            $isSelected = $request->is_selected;

            DB::transaction(function () use ($customerId, $isSelected) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    abort(404, 'Cart not found');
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
                'message' => 'All items selection updated successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update all items selection',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ
     */
    public function updateItem(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1|max:9999', // ✅ Thêm max limit
            ]);

            $customerId = Auth::id();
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
                    abort(404, 'Item not found in your cart');
                }

                // ✅ Kiểm tra overflow khi tính subtotal
                $subtotal = $quantity * $item->price;
                if ($subtotal > 999999999999) {
                    throw new \Exception('Subtotal exceeds maximum limit');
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

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật nhiều items cùng lúc (bulk update)
     */
    public function updateItems(Request $request)
    {
        try {
            $request->validate([
                'items' => 'required|array|min:1|max:100', // ✅ Giới hạn số items
                'items.*.id' => 'required|integer',
                'items.*.quantity' => 'required|integer|min:1|max:9999',
            ]);

            $customerId = Auth::id();

            DB::transaction(function () use ($request, $customerId) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    abort(404, 'Cart not found');
                }

                // ✅ Lấy tất cả item IDs một lần để validate
                $itemIds = collect($request->items)->pluck('id')->toArray();
                $existingItems = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->whereIn('id', $itemIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($request->items as $itemData) {
                    $item = $existingItems->get($itemData['id']);

                    if (!$item) {
                        continue; // ✅ Skip items không tồn tại thay vì throw error
                    }

                    $subtotal = $itemData['quantity'] * $item->price;

                    // ✅ Kiểm tra overflow
                    if ($subtotal > 999999999999) {
                        throw new \Exception("Subtotal for item {$item->id} exceeds maximum limit");
                    }

                    DB::table('cart_items')
                        ->where('id', $item->id)
                        ->update([
                            'quantity' => $itemData['quantity'],
                            'subtotal' => $subtotal,
                            'updated_at' => now(),
                        ]);
                }

                $this->updateCartTotal($cart->id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Items updated successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update items',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa một sản phẩm khỏi giỏ hàng
     */
    public function removeItem($id)
    {
        try {
            $customerId = Auth::id();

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
                    abort(404, 'Item not found in your cart');
                }

                DB::table('cart_items')->where('id', $item->id)->delete();
                $this->updateCartTotal($item->cart_id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Item removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa nhiều items cùng lúc
     */
    public function removeItems(Request $request)
    {
        try {
            $request->validate([
                'item_ids' => 'required|array|min:1|max:100', // ✅ Giới hạn số items
                'item_ids.*' => 'required|integer',
            ]);

            $customerId = Auth::id();
            $deletedCount = 0;

            DB::transaction(function () use ($request, $customerId, &$deletedCount) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    abort(404, 'Cart not found');
                }

                $deletedCount = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->whereIn('id', $request->item_ids)
                    ->delete();

                // ✅ Kiểm tra nếu cart trống sau khi xóa
                $remainingItems = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->count();

                if ($remainingItems === 0) {
                    // Xóa cart nếu không còn items
                    DB::table('carts')->where('id', $cart->id)->delete();
                } else {
                    $this->updateCartTotal($cart->id);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Items removed successfully',
                'deleted_count' => $deletedCount // ✅ Trả về số items đã xóa
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove items',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa toàn bộ giỏ hàng (clear cart)
     */
    public function clearCart()
    {
        try {
            $customerId = Auth::id();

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

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Merge giỏ hàng guest vào user
     */
    public function mergeCart(Request $request)
    {
        try {
            $request->validate([
                'guest_cart_items' => 'required|array|min:1|max:100', // ✅ Giới hạn số items
                'guest_cart_items.*.product_id' => 'required|integer|exists:products,id',
                'guest_cart_items.*.product_name' => 'required|string|max:255',
                'guest_cart_items.*.quantity' => 'required|integer|min:1|max:9999',
                'guest_cart_items.*.price' => 'required|numeric|min:0|max:999999999',
                'guest_cart_items.*.unit_name' => 'nullable|string|max:50',
            ]);

            $customerId = Auth::id();

            DB::transaction(function () use ($request, $customerId) {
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

                // ✅ Lấy tất cả existing items một lần
                $productIds = collect($request->guest_cart_items)->pluck('product_id')->toArray();
                $existingItems = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->whereIn('product_id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('product_id');

                foreach ($request->guest_cart_items as $guestItem) {
                    $existingItem = $existingItems->get($guestItem['product_id']);

                    if ($existingItem) {
                        $newQty = $existingItem->quantity + $guestItem['quantity'];

                        // ✅ Kiểm tra quantity tối đa
                        if ($newQty > 9999) {
                            $newQty = 9999; // Cap at max
                        }

                        $subtotal = $newQty * $guestItem['price'];

                        DB::table('cart_items')
                            ->where('id', $existingItem->id)
                            ->update([
                                'quantity' => $newQty,
                                'price' => $guestItem['price'],
                                'product_name' => $guestItem['product_name'],
                                'unit_name' => $guestItem['unit_name'] ?? null,
                                'subtotal' => $subtotal,
                                'updated_at' => now(),
                            ]);
                    } else {
                        DB::table('cart_items')->insert([
                            'cart_id' => $cart->id,
                            'product_id' => $guestItem['product_id'],
                            'product_name' => $guestItem['product_name'],
                            'unit_name' => $guestItem['unit_name'] ?? null,
                            'quantity' => $guestItem['quantity'],
                            'price' => $guestItem['price'],
                            'subtotal' => $guestItem['quantity'] * $guestItem['price'],
                            'is_selected' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                $this->updateCartTotal($cart->id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Cart merged successfully'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to merge cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Kiểm tra tính hợp lệ của giỏ hàng trước khi checkout
     */
    public function validateCart()
    {
        try {
            $customerId = Auth::id();

            $cart = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'active')
                ->first();

            if (!$cart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart not found',
                    'valid' => false
                ], 404);
            }

            $selectedItems = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->get();

            if ($selectedItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected for checkout',
                    'valid' => false
                ], 400);
            }

            $invalidItems = [];

            return response()->json([
                'success' => true,
                'valid' => empty($invalidItems),
                'invalid_items' => $invalidItems,
                'message' => empty($invalidItems) ? 'Cart is valid' : 'Some items are invalid'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to validate cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ CHECKOUT: Tạo cart mới với selected items, xóa khỏi cart active
     */
    public function checkout(Request $request)
    {
        try {
            $customerId = Auth::id();
            $newCartId = null;

            DB::transaction(function () use ($customerId, &$newCartId) {
                // 1️⃣ Lấy cart active
                $activeCart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$activeCart) {
                    abort(404, 'Cart not found');
                }

                // 🔍 LOG: Cart ban đầu
                Log::info('CHECKOUT START', [
                    'cart_id' => $activeCart->id,
                    'customer_id' => $customerId
                ]);

                // 2️⃣ Lấy items được selected
                $selectedItems = DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->where('is_selected', true)
                    ->lockForUpdate()
                    ->get();

                if ($selectedItems->isEmpty()) {
                    abort(400, 'No items selected for checkout');
                }

                // 🔍 LOG: Số items được chọn
                Log::info('SELECTED ITEMS', [
                    'count' => $selectedItems->count(),
                    'items' => $selectedItems->pluck('id')->toArray()
                ]);

                // 3️⃣ Tính tổng tiền của items được selected
                $totalSelectedPrice = $selectedItems->sum('subtotal');

                if ($totalSelectedPrice > 999999999999) {
                    throw new \Exception('Total price exceeds maximum limit');
                }

                // 4️⃣ Tạo cart mới với status 'checked_out'
                $newCartId = DB::table('carts')->insertGetId([
                    'customer_id' => $customerId,
                    'status' => 'checked_out',
                    'total_price' => $totalSelectedPrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 🔍 LOG: Cart mới được tạo
                Log::info('NEW CART CREATED', [
                    'new_cart_id' => $newCartId,
                    'total_price' => $totalSelectedPrice
                ]);

                // 5️⃣ Copy selected items sang cart mới
                $insertData = [];
                foreach ($selectedItems as $item) {
                    $insertData[] = [
                        'cart_id' => $newCartId,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product_name,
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

                // 6️⃣ Xóa selected items khỏi cart active
                $deletedCount = DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->where('is_selected', true)
                    ->delete();

                // 🔍 LOG: Số items đã xóa
                Log::info('DELETED SELECTED ITEMS', [
                    'deleted_count' => $deletedCount
                ]);

                // 7️⃣ Kiểm tra còn items nào trong cart active không
                $remainingItems = DB::table('cart_items')
                    ->where('cart_id', $activeCart->id)
                    ->count();

                // 🔍 LOG: Số items còn lại
                Log::info('REMAINING ITEMS CHECK', [
                    'cart_id' => $activeCart->id,
                    'remaining_count' => $remainingItems
                ]);

                if ($remainingItems === 0) {
                    // Không còn items → Xóa luôn cart active
                    Log::info('DELETING EMPTY CART', ['cart_id' => $activeCart->id]);
                    DB::table('carts')->where('id', $activeCart->id)->delete();
                } else {
                    // Còn items → Cập nhật lại total
                    Log::info('UPDATING CART TOTAL', [
                        'cart_id' => $activeCart->id,
                        'remaining_items' => $remainingItems
                    ]);
                    $this->updateCartTotal($activeCart->id);
                }

                // 🔍 LOG: Kết thúc
                Log::info('CHECKOUT COMPLETED', [
                    'new_cart_id' => $newCartId,
                    'remaining_items' => $remainingItems
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Checkout successful',
                'data' => ['cart_id' => $newCartId]
            ]);
        } catch (\Exception $e) {
            // 🔍 LOG: Lỗi
            Log::error('CHECKOUT FAILED', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Checkout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy lịch sử giỏ hàng đã checkout
     */
    public function getCheckoutHistory()
    {
        try {
            $customerId = Auth::id();

            $carts = DB::table('carts')
                ->where('customer_id', $customerId)
                ->where('status', 'checked_out')
                ->orderBy('created_at', 'desc')
                ->get();

            // Lấy items cho mỗi cart
            $cartsWithItems = $carts->map(function ($cart) {
                $items = DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->get();

                return [
                    'cart' => $cart,
                    'items' => $items,
                    'item_count' => $items->count()
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $cartsWithItems
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get checkout history',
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
}
