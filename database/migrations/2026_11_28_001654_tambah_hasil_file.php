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
        Schema::table('bounties', function (Blueprint $table) {
            $table->string('hasil_file')->nullable()->after('hasil_link');
            $table->string('hasil_file_nama')->nullable()->after('hasil_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bounties', function (Blueprint $table) {
            $table->dropColumn(['hasil_file', 'hasil_file_nama']);
        });
    }
};
