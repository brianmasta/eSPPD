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
        Schema::create('sppd_biayas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppd_id')->unique()->constrained('sppds')->cascadeOnDelete();
            $table->decimal('uang_harian', 15, 2)->default(0);
            $table->decimal('transport', 15, 2)->default(0);
            $table->decimal('penginapan', 15, 2)->default(0);
            $table->decimal('tiket', 15, 2)->default(0);
            $table->decimal('biaya_lainnya', 15, 2)->default(0);
            $table->decimal('total_biaya', 15, 2)->default(0);
            $table->string('status_verifikasi', 50)->default('draft')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_biayas');
    }
};
