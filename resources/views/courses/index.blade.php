@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <small class="text-uppercase fw-bold" style="font-size:0.75rem; letter-spacing:1px; color:#d63384;">
                Course Management
            </small>
            <h2 class="mt-1" style="color:#c2185b; font-weight:700;">Kelola Course</h2>
            <p class="text-muted">Admin dan Operator dapat memperbarui course. Aksi delete hanya tersedia untuk Admin.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn px-4 py-2" style="background:linear-gradient(135deg, #e91e63, #c2185b); color:white; border:none; border-radius:8px;">
            <i class="bi bi-plus-lg"></i> Tambah Course
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4" style="border:1px solid #f8bbd0; border-radius:12px; background:white;">
        <div class="card-body p-4">
            <form action="{{ route('courses.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold" style="color:#c2185b;">Cari course</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="Contoh: PHP, Laravel, SQL"
                               value="{{ request('search') }}"
                               style="border-color:#f8bbd0;">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color:#c2185b;">Status</label>
                        <select name="status" class="form-select" style="border-color:#f8bbd0;">
                            <option value="">Semua status</option>
                            <option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option>
                            <option value="closed" {{ request('status')=='closed'?'selected':'' }}>Closed</option>
                            <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn w-100" style="background:linear-gradient(135deg, #e91e63, #c2185b); color:white; border:none;">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
            <small class="text-muted mt-2 d-block">
                Pencarian tetap berfungsi tanpa JavaScript; live search hanya enhancement.
            </small>
        </div>
    </div>

    <!-- Table -->
    <div class="card" style="border:1px solid #f8bbd0; border-radius:12px; overflow:hidden;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:linear-gradient(135deg, #f8bbd0, #f48fb1);">
                        <tr>
                            <th class="ps-4" style="color:#880e4f;">Course</th>
                            <th style="color:#880e4f;">Status</th>
                            <th style="color:#880e4f;">Biaya</th>
                            <th style="color:#880e4f;">Kuota</th>
                            <th style="color:#880e4f;">Tanggal Mulai</th>
                            <th class="text-end pe-4" style="color:#880e4f;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg, #f8bbd0, #f48fb1); display:flex; align-items:center; justify-content:center; margin-right:12px; color:#c2185b; font-weight:bold;">
                                        {{ substr($course->code, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="color:#880e4f;">{{ $course->name }}</div>
                                        <small class="text-muted">{{ $course->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($course->status == 'open')
                                    <span class="badge" style="background:#4caf50; color:white; padding:4px 12px; border-radius:20px; font-size:0.75rem;">open</span>
                                @elseif($course->status == 'closed')
                                    <span class="badge" style="background:#9e9e9e; color:white; padding:4px 12px; border-radius:20px; font-size:0.75rem;">closed</span>
                                @else
                                    <span class="badge" style="background:#ff9800; color:white; padding:4px 12px; border-radius:20px; font-size:0.75rem;">draft</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($course->price, 0, ',', '.') }}</td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ \Carbon\Carbon::parse($course->start_date)->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="btn btn-sm me-1" style="border:1px solid #e91e63; color:#e91e63; background:white;">Detail</a>
                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="btn btn-sm me-1" style="border:1px solid #ff9800; color:#ff9800; background:white;">Edit</a>
                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus course ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="border:1px solid #f44336; color:#f44336; background:white;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Tidak ada course ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($courses->hasPages())
    <div class="mt-3">
        {{ $courses->links() }}
    </div>
    @endif

</div>

<style>
    .table tbody tr:hover {
        background-color: #fce4ec !important;
    }
    .btn:hover {
        opacity: 0.85;
    }
</style>
@endsection