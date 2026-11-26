<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bounty_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dari_id')->constrained('users');
            $table->foreignId('untuk_id')->constrained('users');
            $table->unsignedTinyInteger('bintang');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['bounty_id', 'dari_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};