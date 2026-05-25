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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('type', 50)->index(); // order, promotion, system, general
            $table->string('title');
            $table->text('body');
            $table->json('data')->nullable(); // Dữ liệu bổ sung (order_id, url, etc)

            // Trạng thái đọc
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();

            // Trạng thái gửi FCM
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();

            // Độ ưu tiên
            $table->enum('priority', ['low', 'normal', 'high'])->default('normal');

            // Lên lịch gửi (optional)
            $table->timestamp('scheduled_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index(['user_id', 'is_read', 'created_at']);
            $table->index(['type', 'created_at']);
            $table->index(['is_sent', 'scheduled_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
