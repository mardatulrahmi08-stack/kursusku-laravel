@extends('layouts.app')

@section('title', 'Participant - KursusKu')

@section('content')
<div class="main-container">

    <div class="label-pink">PARTICIPANT MANAGEMENT</div>
    <h1 class="page-title">Daftar Participant</h1>
    <p class="page-subtitle">Kelola semua participant dan course yang mereka ikuti.</p>

    {{-- SEARCH --}}
    <div class="section-box mb-4">
        <form method="GET" action="{{ route('participant') }}" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label small text-muted mb-1">Cari nama atau email participant</label>
                <input type="text" name="search" class="form-control" placeholder="Contoh: Mardatul Rahmi" value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn-pink-solid flex-fill">Cari</button>
                <a href="{{ route('participant') }}" class="btn-pink-outline flex-fill text-center">Reset</a>
            </div>
        </form>
    </div>

    {{-- TABEL PARTICIPANT --}}
    <div class="section-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Total: {{ $participants->count() }} Participant</h5>
            <a href="{{ route('participants.create') }}" class="btn-pink-outline">+ Tambah Participant</a>
        </div>

        <div class="table-responsive">
            <table class="table-rbac">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Course yang Diikuti</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $p)
                    <tr>
                        <td>
                            @if ($p->photo)
                                <img src="{{ asset('storage/' . $p->photo) }}" alt="{{ $p->name }}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid var(--pink-light);">
                            @else
                                <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#e91e63,#b02a5b);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
                                    {{ strtoupper(substr($p->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        <td>
                            @forelse($p->courses as $course)
                                <span class="badge-status badge-open">{{ $course->name }}</span>
                            @empty
                                <span class="text-muted">Belum enroll</span>
                            @endforelse
                        </td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('participants.edit', $p->id) }}" class="btn-aksi btn-edit">Edit</a>
                            <form method="POST" action="{{ route('participants.destroy', $p->id) }}" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-aksi btn-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:2rem;color:var(--pink);"></i>
                            <p class="mt-2 mb-0">Tidak ada participant</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection