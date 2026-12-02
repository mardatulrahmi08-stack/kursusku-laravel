@extends('layouts.dashboard')

@section('title', 'Course')

@section('content')

    <div style="margin-bottom: 25px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Daftar Kursus</h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">Data diambil dari MySQL melalui Eloquent.</p>
    </div>

    <!-- Search & Filter -->
    <div style="display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
        <input type="text" placeholder="Cari kode atau nama kursus..." 
               style="flex: 1; min-width: 250px; padding: 10px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none;">
        <select style="padding: 10px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; background: white;">
            <option>Semua Status</option>
            <option>Open</option>
            <option>Closed</option>
            <option>Draft</option>
        </select>
        <button style="background: #db2777; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">Cari</button>
        <button style="background: #f1f5f9; color: #475569; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">Reset</button>
    </div>

    <!-- Table Card -->
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #db2777; color: white;">
                    <th style="padding: 14px 16px; text-align: left; font-size: 14px; font-weight: 600;">No.</th>
                    <th style="padding: 14px 16px; text-align: left; font-size: 14px; font-weight: 600;">Kode</th>
                    <th style="padding: 14px 16px; text-align: left; font-size: 14px; font-weight: 600;">Nama</th>
                    <th style="padding: 14px 16px; text-align: right; font-size: 14px; font-weight: 600;">Biaya</th>
                    <th style="padding: 14px 16px; text-align: center; font-size: 14px; font-weight: 600;">Kuota</th>
                    <th style="padding: 14px 16px; text-align: left; font-size: 14px; font-weight: 600;">Mulai</th>
                    <th style="padding: 14px 16px; text-align: center; font-size: 14px; font-weight: 600;">Status</th>
                    <th style="padding: 14px 16px; text-align: center; font-size: 14px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $index => $course)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b;">{{ $index + 1 }}</td>
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b; font-weight: 600;">{{ $course->code ?? $course->kode ?? '-' }}</td>
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b;">{{ $course->name ?? $course->nama ?? '-' }}</td>
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b; text-align: right;">Rp {{ number_format($course->price ?? $course->biaya ?? 0, 0, ',', '.') }}</td>
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b; text-align: center;">{{ $course->quota ?? $course->kuota ?? 0 }}</td>
                        <td style="padding: 14px 16px; font-size: 14px; color: #1e293b;">{{ \Carbon\Carbon::parse($course->start_date ?? $course->mulai ?? null)->format('d/m/Y') }}</td>
                        <td style="padding: 14px 16px; text-align: center;">
                            @php
                                $status = strtolower($course->status ?? 'draft');
                                $statusColors = [
                                    'open' => 'background: #dcfce7; color: #16a34a;',
                                    'closed' => 'background: #fee2e2; color: #dc2626;',
                                    'draft' => 'background: #fef3c7; color: #d97706;',
                                ];
                            @endphp
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; {{ $statusColors[$status] ?? 'background: #f1f5f9; color: #64748b;' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: center;">
                            <a href="#" style="background: transparent; border: 1px solid #db2777; color: #db2777; padding: 6px 14px; border-radius: 6px; font-size: 12px; text-decoration: none; margin-right: 5px; font-weight: 600;">Detail</a>
                            <a href="#" style="background: transparent; border: 1px solid #f59e0b; color: #f59e0b; padding: 6px 14px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600;">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">Belum ada data kursus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection