<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class SuratTugas extends Model
{
    use SoftDeletes;

    protected $table = 'surat_tugas';

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'maksud_perjalanan',
        'tempat_berangkat',
        'tempat_tujuan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'catatan',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_berangkat' => 'date',
        'tanggal_kembali' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function pegawais()
    {
        return $this->belongsToMany(Pegawai::class, 'surat_tugas_pegawai')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function sppds()
    {
        return $this->hasMany(Sppd::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvalLogs()
    {
        return $this->morphMany(ApprovalLog::class, 'approvable')->latest();
    }
}
