<?php

namespace App\Livewire;

use App\Models\Pegawai;
use Livewire\Component;
use Livewire\WithPagination;

class PegawaiTable extends Component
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
        $pegawais = Pegawai::query()
            ->when(auth()->user()->hasRole('pegawai'), fn ($query) => $query->whereKey(auth()->user()->pegawai_id))
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('nip', 'like', '%'.$this->search.'%')
                        ->orWhere('jabatan', 'like', '%'.$this->search.'%')
                        ->orWhere('unit_kerja', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.pegawai-table', compact('pegawais'));
    }
}
