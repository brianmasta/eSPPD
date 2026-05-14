<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Sppd extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'surat_tugas_id',
        'pegawai_id',
        'nomor_sppd',
        'tanggal_sppd',
        'maksud_perjalanan',
        'alat_angkut',
        'tempat_berangkat',
        'tempat_tujuan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'pejabat_pembuat_komitmen',
        'pejabat_pengesah',
        'status',
        'created_by',
    ];

    protected $casts = [
        'tanggal_sppd' => 'date',
        'tanggal_berangkat' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function suratTugas()
    {
        return $this->belongsTo(SuratTugas::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function biaya()
    {
        return $this->hasOne(SppdBiaya::class);
    }

    public function buktis()
    {
        return $this->hasMany(SppdBukti::class)->latest();
    }

    public function laporan()
    {
        return $this->hasOne(SppdLaporan::class);
    }

    public function approvalLogs()
    {
        return $this->morphMany(ApprovalLog::class, 'approvable')->latest();
    }
}
