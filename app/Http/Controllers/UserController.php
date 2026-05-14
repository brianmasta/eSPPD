<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\RiwayatPerubahan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const ROLES = ['admin', 'operator', 'pimpinan', 'bendahara', 'pegawai'];

    public function index(Request $request)
    {
        $users = User::query()
            ->with('pegawai')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('email', 'like', '%'.$request->q.'%')
                    ->orWhere('role', 'like', '%'.$request->q.'%');
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', [
            'user' => new User(['role' => 'operator']),
            'roles' => self::ROLES,
            'pegawais' => Pegawai::query()->where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = User::create($data);

        RiwayatPerubahan::catat('akun', 'buat', 'Membuat akun '.$user->email, $user, null, $user->makeHidden('password')->toArray());

        return redirect()->route('users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', [
            'user' => $user,
            'roles' => self::ROLES,
            'pegawais' => Pegawai::query()->where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $before = $user->makeHidden('password')->toArray();
        $data = $this->validated($request, $user);
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);
        RiwayatPerubahan::catat('akun', 'ubah', 'Mengubah akun '.$user->email, $user, $before, $user->fresh()->makeHidden('password')->toArray());

        return redirect()->route('users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if(auth()->id() === $user->id, 403, 'Akun yang sedang digunakan tidak dapat dihapus.');
        abort_if($user->role === 'admin' && User::where('role', 'admin')->count() <= 1, 403, 'Minimal harus ada satu akun admin.');

        $before = $user->makeHidden('password')->toArray();
        $email = $user->email;
        $user->delete();

        RiwayatPerubahan::catat('akun', 'hapus', 'Menghapus akun '.$email, null, $before, null);

        return redirect()->route('users.index')->with('success', 'Akun berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(self::ROLES)],
            'pegawai_id' => ['nullable', 'required_if:role,pegawai', 'exists:pegawais,id', Rule::unique('users', 'pegawai_id')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
