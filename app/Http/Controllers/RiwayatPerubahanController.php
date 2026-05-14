<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use Illuminate\Http\Request;

class RiwayatPerubahanController extends Controller
{
    public function index(Request $request)
    {
        $riwayats = RiwayatPerubahan::query()
            ->with('user')
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori', $request->kategori))
            ->when($request->filled('q'), fn ($query) => $query->where('ringkasan', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $kategori = RiwayatPerubahan::query()->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('riwayat.index', compact('riwayats', 'kategori'));
    }
}
