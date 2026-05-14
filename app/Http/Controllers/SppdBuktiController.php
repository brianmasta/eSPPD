<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\Sppd;
use App\Models\SppdBukti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SppdBuktiController extends Controller
{
    public function store(Request $request, Sppd $sppd)
    {
        abort_unless(! $request->user()->hasRole('pegawai') || $request->user()->pegawai_id === $sppd->pegawai_id, 403);

        $data = $request->validate([
            'jenis' => ['required', 'string', 'max:80'],
            'judul' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:5120'],
        ]);

        $file = $request->file('file');
        $path = $file->store('bukti-sppd/'.$sppd->id, 'public');

        $bukti = $sppd->buktis()->create([
            'jenis' => $data['jenis'],
            'judul' => $data['judul'],
            'catatan' => $data['catatan'] ?? null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        RiwayatPerubahan::catat('bukti_sppd', 'unggah', 'Mengunggah bukti '.$bukti->judul.' untuk '.$sppd->nomor_sppd, $bukti, null, $bukti->toArray());

        return back()->with('success', 'Bukti perjalanan berhasil diunggah.');
    }

    public function destroy(Request $request, SppdBukti $bukti)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator', 'bendahara']) || $request->user()->pegawai_id === $bukti->sppd->pegawai_id, 403);

        $before = $bukti->toArray();
        Storage::disk('public')->delete($bukti->file_path);
        $bukti->delete();

        RiwayatPerubahan::catat('bukti_sppd', 'hapus', 'Menghapus bukti '.$before['judul'], null, $before, null);

        return back()->with('success', 'Bukti perjalanan berhasil dihapus.');
    }
}
