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
        Schema::create('sppds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('surat_tugas_id')->index();
            $table->foreignId('pegawai_id')->constrained('pegawais');
            $table->string('nomor_sppd')->unique();
            $table->date('tanggal_sppd');
            $table->text('maksud_perjalanan');
            $table->string('alat_angkut');
            $table->string('tempat_berangkat')->nullable();
            $table->string('tempat_tujuan');
            $table->date('tanggal_berangkat')->index();
            $table->date('tanggal_kembali')->index();
            $table->string('pejabat_pembuat_komitmen')->nullable();
            $table->string('pejabat_pengesah')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['surat_tugas_id', 'pegawai_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppds');
    }
};
