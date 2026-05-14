<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandarBiaya extends Model
{
    protected $fillable = [
        'tujuan',
        'provinsi',
        'kategori',
        'uang_harian',
        'hotel',
        'taxi_pergi',
        'taxi_pulang',
        'representatif',
        'tiket_pergi',
        'tiket_pulang',
        'sumber_dana',
        'sub_kegiatan',
        'aktif',
        'created_by',
    ];

    protected $casts = [
        'uang_harian' => 'decimal:2',
        'hotel' => 'decimal:2',
        'taxi_pergi' => 'decimal:2',
        'taxi_pulang' => 'decimal:2',
        'representatif' => 'decimal:2',
        'tiket_pergi' => 'decimal:2',
        'tiket_pulang' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
