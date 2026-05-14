<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\Sppd;
use App\Models\SuratTugas;
use App\Services\DocumentNumberService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SppdController extends Controller
{
    public function index()
    {
        return view('sppd.index');
    }

    public function create(Request $request, DocumentNumberService $numberService)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);

        $suratTugas = SuratTugas::with('pegawais')
            ->where('status', 'disetujui_pimpinan')
            ->findOrFail($request->integer('surat_tugas_id'));

        return view('sppd.create', [
            'sppd' => new Sppd([
                'surat_tugas_id' => $suratTugas->id,
                'nomor_sppd' => $numberService->sppdNumber(),
                'tanggal_sppd' => now(),
                'maksud_perjalanan' => $suratTugas->maksud_perjalanan,
                'tempat_berangkat' => $suratTugas->tempat_berangkat,
                'tempat_tujuan' => $suratTugas->tempat_tujuan,
                'tanggal_berangkat' => $suratTugas->tanggal_berangkat,
                'tanggal_kembali' => $suratTugas->tanggal_kembali,
                'status' => 'draft',
            ]),
            'suratTugas' => $suratTugas,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);

        $data = $this->validated($request);
        $suratTugas = SuratTugas::findOrFail($data['surat_tugas_id']);
        abort_unless($suratTugas->status === 'disetujui_pimpinan', 403, 'SPPD hanya bisa dibuat dari surat tugas yang sudah disetujui.');

        $sppd = Sppd::create($data + [
            'created_by' => $request->user()->id,
            'status' => 'draft',
        ]);

        $sppd->approvalLogs()->create([
            'user_id' => $request->user()->id,
            'role' => $request->user()->role,
            'aksi' => 'buat',
            'status_sebelum' => null,
            'status_sesudah' => 'draft',
            'catatan' => 'SPPD dibuat dari surat tugas.',
        ]);
        RiwayatPerubahan::catat('dokumen_sppd', 'buat', 'Membuat SPPD '.$sppd->nomor_sppd, $sppd, null, $sppd->toArray());

        return redirect()->route('sppd.show', $sppd)->with('success', 'SPPD berhasil dibuat.');
    }

    public function show(string $id)
    {
        $sppd = Sppd::with(['suratTugas', 'pegawai', 'biaya', 'buktis.uploader', 'laporan', 'approvalLogs.user'])->findOrFail($id);
        abort_unless(! auth()->user()->hasRole('pegawai') || auth()->user()->pegawai_id === $sppd->pegawai_id, 403);

        return view('sppd.show', compact('sppd'));
    }

    public function edit(string $id)
    {
        $sppd = Sppd::with('suratTugas.pegawais')->findOrFail($id);
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);
        abort_unless($sppd->status === 'draft', 403, 'SPPD ini tidak dapat diedit.');

        return view('sppd.edit', ['sppd' => $sppd, 'suratTugas' => $sppd->suratTugas]);
    }

    public function update(Request $request, string $id)
    {
        $sppd = Sppd::findOrFail($id);
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);
        abort_unless($sppd->status === 'draft', 403, 'SPPD ini tidak dapat diedit.');
        $before = $sppd->toArray();
        $sppd->update($this->validated($request, $sppd->id));
        RiwayatPerubahan::catat('dokumen_sppd', 'ubah', 'Mengubah SPPD '.$sppd->nomor_sppd, $sppd, $before, $sppd->fresh()->toArray());

        return redirect()->route('sppd.show', $sppd)->with('success', 'SPPD berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $sppd = Sppd::findOrFail($id);
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);
        abort_unless($sppd->status === 'draft', 403);
        $before = $sppd->toArray();
        $sppd->update(['status' => 'dibatalkan']);
        RiwayatPerubahan::catat('dokumen_sppd', 'batalkan', 'Membatalkan SPPD '.$sppd->nomor_sppd, $sppd, $before, $sppd->fresh()->toArray());

        return redirect()->route('sppd.index')->with('success', 'SPPD dibatalkan.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'surat_tugas_id' => ['required', 'exists:surat_tugas,id'],
            'pegawai_id' => ['required', 'exists:pegawais,id', Rule::unique('sppds')->where('surat_tugas_id', $request->input('surat_tugas_id'))->ignore($id)],
            'nomor_sppd' => ['required', 'max:255', Rule::unique('sppds', 'nomor_sppd')->ignore($id)],
            'tanggal_sppd' => ['required', 'date'],
            'maksud_perjalanan' => ['required', 'string'],
            'alat_angkut' => ['required', 'string', 'max:255'],
            'tempat_berangkat' => ['nullable', 'string', 'max:255'],
            'tempat_tujuan' => ['required', 'string', 'max:255'],
            'tanggal_berangkat' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_berangkat'],
            'pejabat_pembuat_komitmen' => ['nullable', 'string', 'max:255'],
            'pejabat_pengesah' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
