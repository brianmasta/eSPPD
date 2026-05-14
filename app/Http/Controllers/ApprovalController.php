<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\SuratTugas;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function suratTugas(Request $request, SuratTugas $suratTugas, string $aksi)
    {
        abort_unless($request->user()->hasRole(['admin', 'pimpinan']), 403);
        abort_unless($suratTugas->status === 'diajukan', 403, 'Hanya surat tugas berstatus diajukan yang dapat diproses.');
        abort_unless(in_array($aksi, ['setujui', 'tolak'], true), 404);

        $data = $request->validate(['catatan' => ['nullable', 'string']]);
        $oldStatus = $suratTugas->status;
        $newStatus = $aksi === 'setujui' ? 'disetujui_pimpinan' : 'ditolak';

        $before = $suratTugas->toArray();
        $suratTugas->update([
            'status' => $newStatus,
            'approved_by' => $aksi === 'setujui' ? $request->user()->id : null,
            'approved_at' => $aksi === 'setujui' ? now() : null,
            'rejected_by' => $aksi === 'tolak' ? $request->user()->id : null,
            'rejected_at' => $aksi === 'tolak' ? now() : null,
            'catatan' => $data['catatan'] ?? null,
        ]);

        $suratTugas->approvalLogs()->create([
            'user_id' => $request->user()->id,
            'role' => $request->user()->role,
            'aksi' => $aksi,
            'status_sebelum' => $oldStatus,
            'status_sesudah' => $newStatus,
            'catatan' => $data['catatan'] ?? null,
        ]);
        RiwayatPerubahan::catat('dokumen_spt', $aksi, 'Memproses approval surat tugas '.$suratTugas->nomor_surat, $suratTugas, $before, $suratTugas->fresh()->toArray());

        return back()->with('success', 'Approval surat tugas berhasil diproses.');
    }

    public function biaya(Request $request, SppdBiaya $biaya, string $aksi)
    {
        abort_unless($request->user()->hasRole(['admin', 'bendahara']), 403);
        abort_unless($biaya->status_verifikasi === 'diajukan', 403, 'Hanya biaya yang diajukan yang dapat diverifikasi.');
        abort_unless(in_array($aksi, ['setujui', 'tolak'], true), 404);

        $data = $request->validate(['catatan_verifikasi' => ['nullable', 'string']]);
        $oldStatus = $biaya->status_verifikasi;
        $newStatus = $aksi === 'setujui' ? 'disetujui' : 'ditolak';

        $before = $biaya->toArray();
        $biaya->update([
            'status_verifikasi' => $newStatus,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
        ]);

        $biaya->approvalLogs()->create([
            'user_id' => $request->user()->id,
            'role' => $request->user()->role,
            'aksi' => $aksi,
            'status_sebelum' => $oldStatus,
            'status_sesudah' => $newStatus,
            'catatan' => $data['catatan_verifikasi'] ?? null,
        ]);
        RiwayatPerubahan::catat('rincian_biaya', $aksi, 'Memproses verifikasi biaya SPPD '.$biaya->sppd?->nomor_sppd, $biaya, $before, $biaya->fresh()->toArray());

        if ($aksi === 'setujui') {
            $sppd = Sppd::find($biaya->sppd_id);
            if ($sppd) {
                $sppdBefore = $sppd->toArray();
                $sppd->update(['status' => 'selesai']);
                RiwayatPerubahan::catat('dokumen_sppd', 'selesai', 'Menandai SPPD selesai '.$sppd->nomor_sppd, $sppd, $sppdBefore, $sppd->fresh()->toArray());
            }
        }

        return back()->with('success', 'Verifikasi biaya berhasil diproses.');
    }
}
