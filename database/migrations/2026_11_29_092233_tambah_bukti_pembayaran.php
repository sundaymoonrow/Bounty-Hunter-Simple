<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bounties', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->after('hasil_file_nama');
            $table->string('bukti_bayar_nama')->nullable()->after('bukti_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('bounties', function (Blueprint $table) {
            $table->dropColumn(['bukti_bayar', 'bukti_bayar_nama']);
        });
    }
};