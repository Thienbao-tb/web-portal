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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id(); // id bigint auto increment
            $table->string('title'); // tiêu đề
            $table->text('content')->nullable(); // nội dung chi tiết
            $table->string('promotion_code')->nullable()->unique(); // mã khuyến mãi
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active'); // trạng thái
            $table->string('promotion_type')->nullable(); // loại khuyến mãi
            $table->timestamps(); // created_at, updated_at
            $table->string('created_by')->nullable(); // người tạo
            $table->string('attachment')->nullable(); // file đính kèm
            $table->string('new_column')->nullable(); // cột trống nếu cần
            $table->string('special_policy')->nullable(); // chính sách đặc biệt
            $table->text('note')->nullable(); // ghi chú
            $table->enum('target', ['internal', 'customer'])->default('customer'); // đối tượng áp dụng
            $table->string('image_path')->nullable(); // đường dẫn ảnh
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
