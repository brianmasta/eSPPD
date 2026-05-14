<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standar_biayas', function (Blueprint $table) {
            $table->id();
            $table->string('tujuan');
            $table->string('provinsi')->nullable();
            $table->string('kategori')->default('umum')->index();
            $table->decimal('uang_harian', 15, 2)->default(0);
            $table->decimal('hotel', 15, 2)->default(0);
            $table->decimal('taxi_pergi', 15, 2)->default(0);
            $table->decimal('taxi_pulang', 15, 2)->default(0);
            $table->decimal('representatif', 15, 2)->default(0);
            $table->decimal('tiket_pergi', 15, 2)->default(0);
            $table->decimal('tiket_pulang', 15, 2)->default(0);
            $table->string('sumber_dana')->nullable();
            $table->string('sub_kegiatan')->nullable();
            $table->boolean('aktif')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standar_biayas');
    }
};
