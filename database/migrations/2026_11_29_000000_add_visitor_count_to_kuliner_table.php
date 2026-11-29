<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambah penghitung kunjungan ke tabel kuliner supaya halaman detail
     * bisa menampilkan jumlah pembacaan seperti halaman detail berita.
     */
    public function up(): void
    {
        Schema::table('kuliner', function (Blueprint $table) {
            $table->unsignedBigInteger('visitor_count')->default(0)->after('foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kuliner', function (Blueprint $table) {
            $table->dropColumn('visitor_count');
        });
    }
};
