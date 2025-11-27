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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_peminjam')->constrained('peminjams');
            $table->foreignId('id_admin')->constrained('admins');

            $table->date('tgl_pesan');
            $table->date('tgl_ambil')->nullable();
            $table->date('tgl_wajibkembali')->nullable();
            $table->date('tgl_kembali')->nullable();
            $table->boolean('status_pinjam')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
