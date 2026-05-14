<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPerubahan extends Model
{
    protected $fillable = [
        'user_id',
        'subject_type',
        'subject_id',
        'kategori',
        'aksi',
        'ringkasan',
        'data_sebelum',
        'data_sesudah',
    ];

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
    ];

    public static function catat(string $kategori, string $aksi, string $ringkasan, ?Model $subject = null, ?array $sebelum = null, ?array $sesudah = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'kategori' => $kategori,
            'aksi' => $aksi,
            'ringkasan' => $ringkasan,
            'data_sebelum' => $sebelum,
            'data_sesudah' => $sesudah,
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }
}
