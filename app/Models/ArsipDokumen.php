<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class ArsipDokumen extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'arsipable_type',
        'arsipable_id',
        'kategori',
        'nama_file',
        'path_file',
        'mime_type',
        'ukuran_file',
        'uploaded_by',
    ];

    public function arsipable()
    {
        return $this->morphTo();
    }
}
