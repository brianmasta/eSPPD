<?php

namespace App\Exports;

use App\Models\Sppd;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanPerjalananExport implements FromView
{
    public function __construct(private array $filters = [])
    {
    }

    public function view(): View
    {
        $query = Sppd::query()
            ->with(['pegawai', 'suratTugas', 'biaya'])
            ->latest();

        if ($this->filters['status'] ?? null) {
            $query->where('status', $this->filters['status']);
        }

        if ($this->filters['unit_kerja'] ?? null) {
            $query->whereHas('pegawai', fn ($q) => $q->where('unit_kerja', $this->filters['unit_kerja']));
        }

        if ($this->filters['tanggal_mulai'] ?? null) {
            $query->whereDate('tanggal_berangkat', '>=', $this->filters['tanggal_mulai']);
        }

        if ($this->filters['tanggal_selesai'] ?? null) {
            $query->whereDate('tanggal_kembali', '<=', $this->filters['tanggal_selesai']);
        }

        return view('laporan.export', [
            'sppds' => $query->get(),
        ]);
    }
}
