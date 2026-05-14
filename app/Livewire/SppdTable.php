<?php

namespace App\Livewire;

use App\Models\Sppd;
use Livewire\Component;
use Livewire\WithPagination;

class SppdTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';

    protected string $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $sppds = Sppd::query()
            ->with(['pegawai', 'suratTugas', 'biaya'])
            ->when(auth()->user()->hasRole('pegawai'), fn ($query) => $query->where('pegawai_id', auth()->user()->pegawai_id))
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nomor_sppd', 'like', '%'.$this->search.'%')
                        ->orWhere('tempat_tujuan', 'like', '%'.$this->search.'%')
                        ->orWhereHas('pegawai', fn ($pegawai) => $pegawai->where('nama', 'like', '%'.$this->search.'%'));
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.sppd-table', compact('sppds'));
    }
}
