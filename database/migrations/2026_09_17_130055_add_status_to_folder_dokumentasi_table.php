<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('folder_dokumentasi', function (Blueprint $table) {
            // Menambahkan kolom status (default: draft)
            $table->string('status')->default('draft')->after('nama_folder');
        });
    }

    public function down(): void
    {
        Schema::table('folder_dokumentasi', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};