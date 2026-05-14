<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\StandarBiaya;
use Illuminate\Http\Request;

class StandarBiayaController extends Controller
{
    public function index(Request $request)
    {
        $standars = StandarBiaya::query()
            ->when($request->filled('q'), fn ($query) => $query->where(function ($q) use ($request) {
                $q->where('tujuan', 'like', '%'.$request->q.'%')
                    ->orWhere('provinsi', 'like', '%'.$request->q.'%')
                    ->orWhere('kategori', 'like', '%'.$request->q.'%');
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('standar-biaya.index', compact('standars'));
    }

    public function create()
    {
        return view('standar-biaya.form', ['standar' => new StandarBiaya()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['aktif'] = $request->boolean('aktif');
        $data['created_by'] = $request->user()->id;

        $standar = StandarBiaya::create($data);
        RiwayatPerubahan::catat('standar_biaya', 'buat', 'Membuat standar biaya '.$standar->tujuan, $standar, null, $standar->toArray());

        return redirect()->route('standar-biaya.index')->with('success', 'Standar biaya berhasil ditambahkan.');
    }

    public function edit(StandarBiaya $standarBiaya)
    {
        return view('standar-biaya.form', ['standar' => $standarBiaya]);
    }

    public function update(Request $request, StandarBiaya $standarBiaya)
    {
        $before = $standarBiaya->toArray();
        $data = $this->validated($request);
        $data['aktif'] = $request->boolean('aktif');

        $standarBiaya->update($data);
        RiwayatPerubahan::catat('standar_biaya', 'ubah', 'Mengubah standar biaya '.$standarBiaya->tujuan, $standarBiaya, $before, $standarBiaya->fresh()->toArray());

        return redirect()->route('standar-biaya.index')->with('success', 'Standar biaya berhasil diperbarui.');
    }

    public function destroy(StandarBiaya $standarBiaya)
    {
        $before = $standarBiaya->toArray();
        $standarBiaya->delete();
        RiwayatPerubahan::catat('standar_biaya', 'hapus', 'Menghapus standar biaya '.$before['tujuan'], null, $before, null);

        return redirect()->route('standar-biaya.index')->with('success', 'Standar biaya berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tujuan' => ['required', 'string', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'uang_harian' => ['required', 'numeric', 'min:0'],
            'hotel' => ['required', 'numeric', 'min:0'],
            'taxi_pergi' => ['required', 'numeric', 'min:0'],
            'taxi_pulang' => ['required', 'numeric', 'min:0'],
            'representatif' => ['required', 'numeric', 'min:0'],
            'tiket_pergi' => ['required', 'numeric', 'min:0'],
            'tiket_pulang' => ['required', 'numeric', 'min:0'],
            'sumber_dana' => ['nullable', 'string', 'max:255'],
            'sub_kegiatan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
