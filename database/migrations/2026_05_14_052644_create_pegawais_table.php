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
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 50)->unique();
            $table->string('nama');
            $table->string('pangkat', 100)->nullable();
            $table->string('golongan', 50)->nullable();
            $table->string('jabatan');
            $table->string('unit_kerja');
            $table->string('no_telepon', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
