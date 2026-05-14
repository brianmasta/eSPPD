<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sppd_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppd_id')->unique()->constrained('sppds')->cascadeOnDelete();
            $table->date('tanggal_laporan')->nullable();
            $table->text('hasil_kegiatan')->nullable();
            $table->text('kendala')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status', 50)->default('draft')->index();
            $table->foreignId('submitted_by')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sppd_laporans');
    }
};
