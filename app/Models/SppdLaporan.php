<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppdLaporan extends Model
{
    protected $fillable = [
        'sppd_id',
        'tanggal_laporan',
        'hasil_kegiatan',
        'kendala',
        'tindak_lanjut',
        'catatan',
        'status',
        'submitted_by',
        'submitted_at',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'submitted_at' => 'datetime',
    ];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
