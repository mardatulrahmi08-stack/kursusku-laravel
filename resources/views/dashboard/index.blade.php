@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="main-container">

    <div class="label-pink">STAFF DASHBOARD</div>
    <h1 class="page-title">Halo, {{ $user->nama_lengkap ?? $user->username ?? 'Operator Kursus' }} 👋</h1>
    <p class="page-subtitle">Ringkasan data operasional KursusKu.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Course</div>
                <div class="stat-value" style="color: #0ea5e9;">{{ $totalCourse ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Course Open</div>
                <div class="stat-value" style="color: #10b981;">{{ $courseOpen ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Participant</div>
                <div class="stat-value" style="color: #f59e0b;">{{ $totalParticipant ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Enrollment</div>
                <div class="stat-value" style="color: #ef4444;">{{ $totalEnrollment ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-7">
            <div class="section-box">
                <div class="mb-3">
                    <div class="label-pink">ROLE BASED ACCESS CONTROL</div>
                    <h2 class="section-title mb-0">Hak akses {{ ucfirst($user->role ?? 'Admin') }}</h2>
                </div>

                <table class="table-rbac">
                    <thead>
                        <tr>
                            <th>Fitur</th>
                            <th class="text-center">Admin</th>
                            <th class="text-center">Operator</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Lihat dashboard & data operasional</td><td class="text-center fw-bold">Ya</td><td class="text-center">Ya</td></tr>
                        <tr><td>Tambah / edit Course & Participant</td><td class="text-center fw-bold">Ya</td><td class="text-center">Ya</td></tr>
                        <tr><td>Tambah Enrollment</td><td class="text-center fw-bold">Ya</td><td class="text-center">Ya</td></tr>
                        <tr><td>Delete Course & Participant</td><td class="text-center fw-bold">Ya</td><td class="text-center" style="color:#ef4444;">Tidak</td></tr>
                        <tr><td>Kelola akun Admin / Operator</td><td class="text-center fw-bold">Ya</td><td class="text-center" style="color:#ef4444;">Tidak</td></tr>
                        <tr><td>Edit profil & password sendiri</td><td class="text-center fw-bold">Ya</td><td class="text-center">Ya</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="section-box">
                <div class="mb-3">
                    <div class="label-pink">INFO PROFIL</div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#e91e63,#b02a5b);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin-right:15px;">
                        {{ strtoupper(substr($user->nama_lengkap ?? $user->username ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:1.1rem;font-weight:700;color:var(--ink);">{{ $user->nama_lengkap ?? $user->username }}</div>
                        <span class="badge-status" style="background:var(--pink-light);color:var(--pink);margin-top:4px;">{{ ucfirst($user->role) }}</span>
                    </div>
                </div>

                <div style="background:var(--pink-bg);border-radius:10px;padding:15px;margin-bottom:15px;">
                    <div style="margin-bottom:10px;">
                        <span style="color:var(--muted);font-size:0.85rem;">Email</span>
                        <div style="font-weight:600;color:var(--ink);">{{ $user->email }}</div>
                    </div>
                    <div>
                        <span style="color:var(--muted);font-size:0.85rem;">Login Terakhir</span>
                        <div style="font-weight:600;color:var(--ink);">{{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i') : 'Belum pernah login' }}</div>
                    </div>
                </div>

                <a href="{{ route('profile') }}" class="btn-pink-solid" style="width:100%;text-align:center;display:block;text-decoration:none;">
                    <i class="bi bi-person-circle"></i> Lihat Profil Saya
                </a>
            </div>
        </div>

    </div>
</div>
@endsection