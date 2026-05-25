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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // Không FK, chỉ là reference logic
            $table->unsignedBigInteger('customer_id');

            $table->enum('status', [
                'active',
                'checked_out',
            ])->default('active');

            $table->decimal('total_price', 15, 2)->default(0);

            $table->timestamps();

            // Index để query nhanh
            $table->index('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
