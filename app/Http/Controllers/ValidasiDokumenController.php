<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\SuratTugas;

class ValidasiDokumenController extends Controller
{
    public function suratTugas(SuratTugas $suratTugas)
    {
        return view('validasi.show', [
            'jenis' => 'Surat Tugas',
            'nomor' => $suratTugas->nomor_surat,
            'tanggal' => $suratTugas->tanggal_surat,
            'status' => $suratTugas->status,
            'tujuan' => $suratTugas->tempat_tujuan,
        ]);
    }

    public function sppd(Sppd $sppd)
    {
        return view('validasi.show', [
            'jenis' => 'SPPD',
            'nomor' => $sppd->nomor_sppd,
            'tanggal' => $sppd->tanggal_sppd,
            'status' => $sppd->status,
            'tujuan' => $sppd->tempat_tujuan,
        ]);
    }
}
