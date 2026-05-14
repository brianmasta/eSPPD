<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\Sppd;
use Illuminate\Http\Request;

class SppdLaporanController extends Controller
{
    public function edit(Request $request, Sppd $sppd)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator', 'pimpinan', 'bendahara']) || $request->user()->pegawai_id === $sppd->pegawai_id, 403);

        $sppd->load(['pegawai', 'laporan']);

        return view('sppd.laporan', compact('sppd'));
    }

    public function update(Request $request, Sppd $sppd)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator', 'pimpinan', 'bendahara']) || $request->user()->pegawai_id === $sppd->pegawai_id, 403);

        $data = $request->validate([
            'tanggal_laporan' => ['required', 'date'],
            'hasil_kegiatan' => ['required', 'string'],
            'kendala' => ['nullable', 'string'],
            'tindak_lanjut' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,diajukan,selesai'],
        ]);

        $before = $sppd->laporan?->toArray();
        if ($data['status'] !== 'draft') {
            $data['submitted_by'] = $request->user()->id;
            $data['submitted_at'] = now();
        }

        $laporan = $sppd->laporan()->updateOrCreate(['sppd_id' => $sppd->id], $data);
        RiwayatPerubahan::catat('laporan_perjalanan', $before ? 'ubah' : 'buat', 'Menyimpan laporan perjalanan '.$sppd->nomor_sppd, $laporan, $before, $laporan->fresh()->toArray());

        return redirect()->route('sppd.show', $sppd)->with('success', 'Laporan perjalanan berhasil disimpan.');
    }
}
