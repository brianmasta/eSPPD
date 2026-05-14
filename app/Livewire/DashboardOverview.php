<?php

namespace App\Livewire;

use App\Models\Sppd;
use App\Models\SuratTugas;
use Livewire\Component;

class DashboardOverview extends Component
{
    public function render()
    {
        $pegawaiId = auth()->user()->pegawai_id;
        $isPegawai = auth()->user()->hasRole('pegawai');
        $suratQuery = SuratTugas::query()
            ->when($isPegawai, fn ($query) => $query->whereHas('pegawais', fn ($pegawai) => $pegawai->whereKey($pegawaiId)));
        $sppdQuery = Sppd::query()
            ->when($isPegawai, fn ($query) => $query->where('pegawai_id', $pegawaiId));

        return view('livewire.dashboard-overview', [
            'totalSuratTugas' => (clone $suratQuery)->count(),
            'totalSppd' => (clone $sppdQuery)->count(),
            'totalBiaya' => (clone $sppdQuery)->with('biaya')->get()->sum(fn ($sppd) => (float) ($sppd->biaya?->total_biaya ?? 0)),
            'statusCounts' => (clone $suratQuery)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'latestSuratTugas' => (clone $suratQuery)->with('pegawais')->latest()->take(5)->get(),
            'pendingApproval' => $isPegawai ? collect() : SuratTugas::where('status', 'diajukan')->latest()->take(5)->get(),
        ]);
    }
}
