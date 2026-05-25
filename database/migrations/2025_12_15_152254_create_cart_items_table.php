<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // Tham chiếu logic (không FK)
            $table->unsignedBigInteger('cart_id');
            $table->unsignedBigInteger('product_id');

            // Số lượng sản phẩm trong giỏ
            $table->integer('quantity')->default(1);

            // Giá tại thời điểm thêm vào giỏ
            $table->decimal('price', 15, 2);

            // Thành tiền = price * quantity
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            // Index để query nhanh
            $table->index('cart_id');
            $table->index('product_id');
            $table->index(['cart_id', 'product_id']); // tránh scan bảng
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
