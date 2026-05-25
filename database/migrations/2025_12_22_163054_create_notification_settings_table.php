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
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();

            // Bật/tắt từng loại thông báo
            $table->boolean('order_enabled')->default(true);
            $table->boolean('promotion_enabled')->default(true);
            $table->boolean('system_enabled')->default(true);
            $table->boolean('general_enabled')->default(true);

            // Bật/tắt push notification
            $table->boolean('push_enabled')->default(true);

            // Bật/tắt email notification
            $table->boolean('email_enabled')->default(true);

            // Giờ im lặng (không gửi notification)
            $table->time('quiet_time_start')->nullable(); // VD: 22:00
            $table->time('quiet_time_end')->nullable(); // VD: 07:00

            $table->timestamps();

            // Index
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
