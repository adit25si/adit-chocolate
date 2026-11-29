<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasJenisForeignKey = collect(Schema::getForeignKeys('varian_cokelat'))
            ->contains(fn (array $foreignKey): bool => in_array('jenis_cokelat_id', $foreignKey['columns'], true)
                && $foreignKey['foreign_table'] === 'jenis_cokelat');

        if (! Schema::hasColumn('jenis_cokelat', 'nama_jenis')) {
            Schema::table('jenis_cokelat', function (Blueprint $table): void {
                $table->string('nama_jenis');
            });
        }

        if (! Schema::hasColumn('jenis_cokelat', 'deskripsi')) {
            Schema::table('jenis_cokelat', function (Blueprint $table): void {
                $table->text('deskripsi')->nullable();
            });
        }

        if (! Schema::hasColumn('varian_cokelat', 'jenis_cokelat_id')) {
            Schema::table('varian_cokelat', function (Blueprint $table): void {
                $table->foreignId('jenis_cokelat_id');
            });
        }

        if (! Schema::hasColumn('varian_cokelat', 'nama_varian')) {
            Schema::table('varian_cokelat', function (Blueprint $table): void {
                $table->string('nama_varian');
            });
        }

        if (! Schema::hasColumn('varian_cokelat', 'harga')) {
            Schema::table('varian_cokelat', function (Blueprint $table): void {
                $table->decimal('harga', 12, 2);
            });
        }

        if (! Schema::hasColumn('varian_cokelat', 'stok')) {
            Schema::table('varian_cokelat', function (Blueprint $table): void {
                $table->integer('stok')->default(0);
            });
        }

        if (! $hasJenisForeignKey) {
            Schema::table('varian_cokelat', function (Blueprint $table): void {
                $table->foreign('jenis_cokelat_id')
                    ->references('id')
                    ->on('jenis_cokelat')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Keep repaired columns in place; the original create migrations require them.
    }
};
