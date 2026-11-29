<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian_cokelat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_cokelat_id')
                ->constrained('jenis_cokelat')
                ->cascadeOnDelete();

            $table->string('nama_varian');
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_cokelat');
    }
};
