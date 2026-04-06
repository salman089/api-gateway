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
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();
            // Nullable because a user might try a fake key, and we still want to log that failed attempt!
            $table->foreignId('api_key_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('endpoint');
            $table->string('ip_address')->nullable();
            $table->integer('status_code'); // e.g., 200 (Success), 401 (Unauthorized), 429 (Rate Limited)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
