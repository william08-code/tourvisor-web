<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // =========================
        // FOTO AKOMODASI
        // =========================
        Schema::table('foto_akomodasi', function (Blueprint $table) {
            $table->dropForeign('foto_akomodasi_ibfk_1');

            $table->foreign('id_akomodasi')
                ->references('id_akomodasi')
                ->on('akomodasi')
                ->onDelete('cascade');
        });

        // =========================
        // HARGA OTA
        // =========================
        Schema::table('harga_ota', function (Blueprint $table) {
            $table->dropForeign('harga_ota_ibfk_1');

            $table->foreign('id_akomodasi')
                ->references('id_akomodasi')
                ->on('akomodasi')
                ->onDelete('cascade');
        });

        // =========================
        // PIVOT FASILITAS
        // =========================
        Schema::table('akomodasi_fasilitas', function (Blueprint $table) {
            $table->dropForeign('akomodasi_fasilitas_ibfk_1');

            $table->foreign('id_akomodasi')
                ->references('id_akomodasi')
                ->on('akomodasi')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};
