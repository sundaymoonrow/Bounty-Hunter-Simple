<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bounty_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bounty_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('jenis', 40);
            $table->string('keterangan', 255);
            $table->timestamps();

            $table->index('bounty_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bounty_aktivitas');
    }
};