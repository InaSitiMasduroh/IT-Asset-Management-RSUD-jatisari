<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('asset_code')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('processor')->nullable();
            $table->string('ram')->nullable();
            $table->string('vga')->nullable();
            $table->string('storage')->nullable();
            $table->string('os')->nullable();
            $table->string('ip_address')->nullable();
            $table->year('purchase_year')->nullable();
            $table->string('location')->nullable();
            $table->string('user')->nullable();
            $table->enum('condition', ['baik', 'rusak', 'dalam perbaikan'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
