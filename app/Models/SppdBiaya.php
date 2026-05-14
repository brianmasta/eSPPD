<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppdBiaya extends Model
{
    protected $fillable = [
        'sppd_id',
        'keperluan_1',
        'keperluan_2',
        'uang_harian',
        'transport',
        'penginapan',
        'tiket',
        'biaya_lainnya',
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
        'total_biaya',
        'status_verifikasi',
        'verified_by',
        'verified_at',
        'catatan_verifikasi',
    ];

    protected $casts = [
        'uang_harian' => 'decimal:2',
        'transport' => 'decimal:2',
        'penginapan' => 'decimal:2',
        'tiket' => 'decimal:2',
        'biaya_lainnya' => 'decimal:2',
        'harga_tiket_pergi' => 'decimal:2',
        'harga_tiket_pulang' => 'decimal:2',
        'harga_hotel_penginapan' => 'decimal:2',
        'total_penginapan' => 'decimal:2',
        'uang_harian_lumsum' => 'decimal:2',
        'total_lumsum' => 'decimal:2',
        'taxi_pergi' => 'decimal:2',
        'taxi_pulang' => 'decimal:2',
        'total_taxi' => 'decimal:2',
        'representatif' => 'decimal:2',
        'total_representatif' => 'decimal:2',
        'nilai_total' => 'decimal:2',
        'total_biaya' => 'decimal:2',
        'tanggal_kwitansi' => 'date',
        'verified_at' => 'datetime',
    ];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approvalLogs()
    {
        return $this->morphMany(ApprovalLog::class, 'approvable')->latest();
    }
}
