<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_masuk', function (Blueprint $table) {
            $table->dropColumn(['id_barang', 'nama_barang']);
            $table->string('nomor_faktur', 100)->after('id');
            $table->renameColumn('jumlah', 'jumlah_item');
            $table->string('bukti_file')->nullable()->after('jumlah_item');
        });
    }

    public function down(): void
    {
        Schema::table('barang_masuk', function (Blueprint $table) {
            $table->dropColumn(['nomor_faktur', 'bukti_file']);
            $table->renameColumn('jumlah_item', 'jumlah');
            $table->string('id_barang', 50)->after('id');
            $table->string('nama_barang', 255)->after('id_barang');
        });
    }
};
