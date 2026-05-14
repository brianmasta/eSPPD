<?php

namespace App\Livewire;

use App\Models\SuratTugas;
use Livewire\Component;
use Livewire\WithPagination;

class SuratTugasTable extends Component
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
        $suratTugas = SuratTugas::query()
            ->with('pegawais')
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nomor_surat', 'like', '%'.$this->search.'%')
                        ->orWhere('maksud_perjalanan', 'like', '%'.$this->search.'%')
                        ->orWhere('tempat_tujuan', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.surat-tugas-table', compact('suratTugas'));
    }
}
