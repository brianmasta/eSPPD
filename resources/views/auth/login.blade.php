@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: radial-gradient(circle at 22% 12%, rgba(15,118,110,.16), transparent 30%), linear-gradient(135deg, #f3f7f8 0%, #e8f1ef 100%);">
    <div class="w-100" style="max-width: 440px;">
    <div class="page-card p-4">
        <div class="mb-4 text-center">
            <img src="{{ asset('app-icon.svg') }}" alt="Ikon eSPPD" style="width:72px;height:72px;border-radius:18px;box-shadow:0 14px 30px rgba(18,48,71,.18);" class="mb-3">
            <div class="d-inline-block mb-2 px-3 py-2 rounded-pill fw-semibold" style="background:#e2f4f1;color:#123047;border:1px solid #abd8d1;box-shadow:0 6px 16px rgba(18,48,71,.06);">Sistem Informasi Perjalanan Dinas</div>
            <h1 class="h3 mb-1 fw-bold">eSPPD</h1>
            <p class="text-secondary mb-0">Kelola surat tugas, SPPD, biaya, bukti, approval, dan laporan dalam satu tempat.</p>
        </div>
        <form method="post" action="{{ route('login.store') }}" class="d-grid gap-3">
            @csrf
            <div>
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email', 'admin@esppd.test') }}" required autofocus>
            </div>
            <div>
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" value="password" required>
            </div>
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="remember">
                <span class="form-check-label">Ingat saya</span>
            </label>
            @include('partials.flash')
            <button class="btn btn-info text-white" type="submit"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
        </form>
    </div>
    <div class="text-center mt-3 small text-secondary">Powered by <strong>Combrof Digital Solution</strong></div>
    </div>
</div>
@endsection
