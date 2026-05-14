<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\RiwayatPerubahan;
use App\Models\SuratTugas;
use App\Services\DocumentNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SuratTugasController extends Controller
{
    public function index()
    {
        return view('surat-tugas.index');
    }

    public function create(DocumentNumberService $numberService)
    {
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);

        return view('surat-tugas.create', [
            'suratTugas' => new SuratTugas([
                'nomor_surat' => $numberService->suratTugasNumber(),
                'tanggal_surat' => now(),
                'tanggal_berangkat' => now(),
                'tanggal_kembali' => now()->addDay(),
                'status' => 'draft',
            ]),
            'pegawais' => Pegawai::query()->where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);

        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request) {
            $suratTugas = SuratTugas::create($data + [
                'created_by' => $request->user()->id,
                'status' => $request->input('aksi') === 'ajukan' ? 'diajukan' : 'draft',
            ]);

            $suratTugas->pegawais()->sync($this->pegawaiSyncPayload($request));
            $this->log($suratTugas, 'buat', null, $suratTugas->status, 'Surat tugas dibuat.');
            RiwayatPerubahan::catat('dokumen_spt', 'buat', 'Membuat surat tugas '.$suratTugas->nomor_surat, $suratTugas, null, $suratTugas->toArray());

            if ($suratTugas->status === 'diajukan') {
                $this->log($suratTugas, 'ajukan', 'draft', 'diajukan', 'Diajukan ke pimpinan.');
                RiwayatPerubahan::catat('dokumen_spt', 'ajukan', 'Mengajukan surat tugas '.$suratTugas->nomor_surat, $suratTugas);
            }
        });

        return redirect()->route('surat-tugas.index')->with('success', 'Surat tugas berhasil disimpan.');
    }

    public function show(string $id)
    {
        $suratTugas = SuratTugas::with(['pegawais', 'sppds.pegawai', 'approvalLogs.user'])->findOrFail($id);

        return view('surat-tugas.show', compact('suratTugas'));
    }

    public function edit(string $id)
    {
        $suratTugas = SuratTugas::with('pegawais')->findOrFail($id);
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);
        abort_unless(in_array($suratTugas->status, ['draft', 'ditolak'], true), 403, 'Surat tugas ini tidak dapat diedit.');

        return view('surat-tugas.edit', [
            'suratTugas' => $suratTugas,
            'pegawais' => Pegawai::query()->where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $suratTugas = SuratTugas::findOrFail($id);
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);
        abort_unless(in_array($suratTugas->status, ['draft', 'ditolak'], true), 403, 'Surat tugas ini tidak dapat diedit.');

        $data = $this->validated($request, $suratTugas->id);
        $oldStatus = $suratTugas->status;
        $newStatus = $request->input('aksi') === 'ajukan' ? 'diajukan' : 'draft';

        $before = $suratTugas->toArray();
        DB::transaction(function () use ($suratTugas, $data, $request, $oldStatus, $newStatus, $before) {
            $suratTugas->update($data + [
                'status' => $newStatus,
                'catatan' => null,
                'rejected_by' => null,
                'rejected_at' => null,
            ]);
            $suratTugas->pegawais()->sync($this->pegawaiSyncPayload($request));
            $this->log($suratTugas, $newStatus === 'diajukan' ? 'ajukan' : 'revisi', $oldStatus, $newStatus, 'Surat tugas diperbarui.');
            RiwayatPerubahan::catat('dokumen_spt', $newStatus === 'diajukan' ? 'ajukan' : 'ubah', 'Mengubah surat tugas '.$suratTugas->nomor_surat, $suratTugas, $before, $suratTugas->fresh()->toArray());
        });

        return redirect()->route('surat-tugas.show', $suratTugas)->with('success', 'Surat tugas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $suratTugas = SuratTugas::findOrFail($id);
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);
        abort_unless(in_array($suratTugas->status, ['draft', 'ditolak'], true), 403);
        $before = $suratTugas->toArray();
        $suratTugas->update(['status' => 'dibatalkan']);
        $this->log($suratTugas, 'batalkan', null, 'dibatalkan', 'Surat tugas dibatalkan.');
        RiwayatPerubahan::catat('dokumen_spt', 'batalkan', 'Membatalkan surat tugas '.$suratTugas->nomor_surat, $suratTugas, $before, $suratTugas->fresh()->toArray());

        return redirect()->route('surat-tugas.index')->with('success', 'Surat tugas dibatalkan.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nomor_surat' => ['required', 'string', 'max:255', Rule::unique('surat_tugas', 'nomor_surat')->ignore($id)],
            'tanggal_surat' => ['required', 'date'],
            'maksud_perjalanan' => ['required', 'string'],
            'tempat_berangkat' => ['nullable', 'string', 'max:255'],
            'tempat_tujuan' => ['required', 'string', 'max:255'],
            'tanggal_berangkat' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_berangkat'],
            'pegawai_ids' => ['required', 'array', 'min:1'],
            'pegawai_ids.*' => ['exists:pegawais,id'],
        ]);
    }

    private function pegawaiSyncPayload(Request $request): array
    {
        return collect($request->input('pegawai_ids', []))
            ->mapWithKeys(fn ($id) => [$id => ['peran' => 'Peserta']])
            ->all();
    }

    private function log(SuratTugas $suratTugas, string $aksi, ?string $before, string $after, ?string $catatan = null): void
    {
        $suratTugas->approvalLogs()->create([
            'user_id' => auth()->id(),
            'role' => auth()->user()->role,
            'aksi' => $aksi,
            'status_sebelum' => $before,
            'status_sesudah' => $after,
            'catatan' => $catatan,
        ]);
    }
}
