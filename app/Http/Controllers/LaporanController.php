<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPerjalananExport;
use App\Models\Sppd;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->query($request);

        return view('laporan.index', [
            'sppds' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['tanggal_mulai', 'tanggal_selesai', 'unit_kerja', 'status']),
        ]);
    }

    public function export(Request $request)
    {
        return Excel::download(new LaporanPerjalananExport($request->all()), 'laporan-perjalanan-dinas.xlsx');
    }

    private function query(Request $request)
    {
        $query = Sppd::query()
            ->with(['pegawai', 'suratTugas', 'biaya'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('unit_kerja')) {
            $query->whereHas('pegawai', fn ($q) => $q->where('unit_kerja', 'like', '%'.$request->unit_kerja.'%'));
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_berangkat', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_kembali', '<=', $request->tanggal_selesai);
        }

        return $query;
    }
}
