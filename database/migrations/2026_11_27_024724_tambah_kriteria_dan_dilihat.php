<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bounties', function (Blueprint $table) {
            $table->text('kriteria')->nullable()->after('deskripsi');
        });

        Schema::table('tawarans', function (Blueprint $table) {
            $table->timestamp('dilihat_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bounties', function (Blueprint $table) {
            $table->dropColumn('kriteria');
        });

        Schema::table('tawarans', function (Blueprint $table) {
            $table->dropColumn('dilihat_at');
        });
    }
};