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
        Schema::table('assets', function (Blueprint $table) {
            $table->string('ssid_access')->nullable();
            $table->string('password_ssid')->nullable();
            $table->string('type_access_point')->nullable();
            $table->string('ip_access')->nullable();
            $table->string('channel')->nullable();
            $table->string('password')->nullable();
            $table->string('firmware')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['ssid_access', 'password_ssid', 'type_access_point', 'ip_access', 'channel', 'password', 'firmware']);
        });
    }
};
