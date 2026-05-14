<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    public function index()
    {
        return view('pegawai.index');
    }

    public function create()
    {
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);

        return view('pegawai.create', ['pegawai' => new Pegawai()]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);

        Pegawai::create($this->validated($request));

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pegawai = Pegawai::with(['suratTugas', 'sppds'])->findOrFail($id);
        abort_unless(auth()->user()->hasRole(['admin', 'operator', 'pimpinan', 'bendahara']) || auth()->user()->pegawai_id === $pegawai->id, 403);

        return view('pegawai.show', compact('pegawai'));
    }

    public function edit(string $id)
    {
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);

        return view('pegawai.edit', ['pegawai' => Pegawai::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        abort_unless($request->user()->hasRole(['admin', 'operator']), 403);
        $pegawai->update($this->validated($request, $pegawai->id));

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        abort_unless(auth()->user()->hasRole(['admin', 'operator']), 403);
        Pegawai::findOrFail($id)->update(['status' => 'nonaktif']);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai dinonaktifkan.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nip' => ['required', 'string', 'max:50', Rule::unique('pegawais', 'nip')->ignore($id)],
            'nama' => ['required', 'string', 'max:255'],
            'pangkat' => ['nullable', 'string', 'max:100'],
            'golongan' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['required', 'string', 'max:255'],
            'unit_kerja' => ['required', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
    }
}
