<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nip',
        'nama',
        'pangkat',
        'golongan',
        'jabatan',
        'unit_kerja',
        'no_telepon',
        'email',
        'status',
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function suratTugas()
    {
        return $this->belongsToMany(SuratTugas::class, 'surat_tugas_pegawai')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function sppds()
    {
        return $this->hasMany(Sppd::class);
    }
}
