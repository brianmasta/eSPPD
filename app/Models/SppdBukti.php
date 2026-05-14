<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppdBukti extends Model
{
    protected $fillable = [
        'sppd_id',
        'jenis',
        'judul',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'catatan',
        'uploaded_by',
    ];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
