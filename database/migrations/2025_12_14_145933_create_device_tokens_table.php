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
        Schema::create('device_tokens', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->index();
            $table->string('device_token', 255)->unique(); // FCM token
            $table->string('device_type', 20)->nullable(); // ios, android
            $table->string('device_name', 100)->nullable(); // iPhone 15, Samsung S24
            $table->string('device_id', 100)->nullable()->index(); // Unique device identifier
            $table->string('app_version', 20)->nullable(); // 1.0.0
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_tokens');
    }
};
