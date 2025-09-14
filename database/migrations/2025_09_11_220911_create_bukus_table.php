<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->foreignId('kategori_id')->nullable()->constrained('kategori')->onDelete('set null');
            $table->string('gambar')->nullable();
            $table->integer('stok')->default(1);
            $table->text('deskripsi')->nullable();
            $table->boolean('dipinjam')->default(false);
            $table->timestamps();
        });

        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'kategori')) {
                $table->dropColumn('kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};