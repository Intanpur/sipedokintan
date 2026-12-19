<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disposisi_pimpinan', function (Blueprint $table) {
            $table->timestamp('token_expires_at')->nullable()->after('token');
        });

        // Token yang sudah ada diberi masa berlaku penuh agar tautan lama tidak langsung mati.
        $ttl = (int) config('services.kurasi.token_ttl_days', 14);

        DB::table('disposisi_pimpinan')
            ->whereNotNull('token')
            ->update(['token_expires_at' => now()->addDays($ttl)]);
    }

    public function down(): void
    {
        Schema::table('disposisi_pimpinan', function (Blueprint $table) {
            $table->dropColumn('token_expires_at');
        });
    }
};
