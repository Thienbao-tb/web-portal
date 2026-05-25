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
        Schema::create('customer_feedbacks', function (Blueprint $table) {
            $table->id();

            // Khách hàng gửi (NULL nếu gửi ẩn danh)
            $table->unsignedBigInteger('customer_id')->nullable();

            // Chủ đề góp ý (dropdown)
            $table->string('subject', 100);

            // Nội dung góp ý
            $table->text('content');

            // Gửi ẩn danh hay không
            $table->boolean('is_anonymous')->default(false);

            // Trạng thái xử lý
            $table->enum('status', [
                'new',
                'in_progress',
                'resolved',
                'closed'
            ])->default('new');

            // Thông tin kỹ thuật
            $table->string('app_version', 20)->nullable();
            $table->string('device_info', 255)->nullable();

            $table->timestamps();

            // Index
            $table->index('customer_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_feedbacks');
    }
};
