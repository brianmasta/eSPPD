<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sppd_biayas', function (Blueprint $table) {
            $table->string('keperluan_1')->nullable()->after('sppd_id');
            $table->string('keperluan_2')->nullable()->after('keperluan_1');
            $table->decimal('harga_tiket_pergi', 15, 2)->default(0)->after('tiket');
            $table->decimal('harga_tiket_pulang', 15, 2)->default(0)->after('harga_tiket_pergi');
            $table->unsignedInteger('lama_menginap')->default(0)->after('harga_tiket_pulang');
            $table->decimal('harga_hotel_penginapan', 15, 2)->default(0)->after('lama_menginap');
            $table->decimal('total_penginapan', 15, 2)->default(0)->after('harga_hotel_penginapan');
            $table->unsignedInteger('lama_lumsum')->default(0)->after('total_penginapan');
            $table->decimal('uang_harian_lumsum', 15, 2)->default(0)->after('lama_lumsum');
            $table->decimal('total_lumsum', 15, 2)->default(0)->after('uang_harian_lumsum');
            $table->decimal('taxi_pergi', 15, 2)->default(0)->after('total_lumsum');
            $table->decimal('taxi_pulang', 15, 2)->default(0)->after('taxi_pergi');
            $table->decimal('total_taxi', 15, 2)->default(0)->after('taxi_pulang');
            $table->unsignedInteger('lama_representatif')->default(0)->after('total_taxi');
            $table->decimal('representatif', 15, 2)->default(0)->after('lama_representatif');
            $table->decimal('total_representatif', 15, 2)->default(0)->after('representatif');
            $table->decimal('nilai_total', 15, 2)->default(0)->after('total_representatif');
            $table->date('tanggal_kwitansi')->nullable()->after('nilai_total');
            $table->string('nama_hotel')->nullable()->after('tanggal_kwitansi');
            $table->string('jenis_transportasi')->nullable()->after('nama_hotel');
            $table->string('nama_maskapai_pergi')->nullable()->after('jenis_transportasi');
            $table->string('nomor_tiket_pergi')->nullable()->after('nama_maskapai_pergi');
            $table->string('kode_booking_pergi')->nullable()->after('nomor_tiket_pergi');
            $table->string('nama_maskapai_pulang')->nullable()->after('kode_booking_pergi');
            $table->string('nomor_tiket_pulang')->nullable()->after('nama_maskapai_pulang');
            $table->string('kode_booking_pulang')->nullable()->after('nomor_tiket_pulang');
            $table->string('sub_kegiatan')->nullable()->after('kode_booking_pulang');
            $table->string('sumber_dana')->nullable()->after('sub_kegiatan');
            $table->string('pptk')->nullable()->after('sumber_dana');
            $table->string('nomor_spm')->nullable()->after('pptk');
            $table->string('nomor_sp2d')->nullable()->after('nomor_spm');
            $table->string('kode_sppd_depan')->nullable()->after('nomor_sp2d');
            $table->string('kode_sppd_belakang')->nullable()->after('kode_sppd_depan');
            $table->text('keterangan')->nullable()->after('kode_sppd_belakang');
        });
    }

    public function down(): void
    {
        Schema::table('sppd_biayas', function (Blueprint $table) {
            $table->dropColumn([
                'keperluan_1',
                'keperluan_2',
                'harga_tiket_pergi',
                'harga_tiket_pulang',
                'lama_menginap',
                'harga_hotel_penginapan',
                'total_penginapan',
                'lama_lumsum',
                'uang_harian_lumsum',
                'total_lumsum',
                'taxi_pergi',
                'taxi_pulang',
                'total_taxi',
                'lama_representatif',
                'representatif',
                'total_representatif',
                'nilai_total',
                'tanggal_kwitansi',
                'nama_hotel',
                'jenis_transportasi',
                'nama_maskapai_pergi',
                'nomor_tiket_pergi',
                'kode_booking_pergi',
                'nama_maskapai_pulang',
                'nomor_tiket_pulang',
                'kode_booking_pulang',
                'sub_kegiatan',
                'sumber_dana',
                'pptk',
                'nomor_spm',
                'nomor_sp2d',
                'kode_sppd_depan',
                'kode_sppd_belakang',
                'keterangan',
            ]);
        });
    }
};
