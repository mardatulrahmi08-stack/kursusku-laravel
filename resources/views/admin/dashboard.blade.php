@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
{{-- STATISTIK --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-pink-500">
        <p class="text-sm text-gray-500">Total Course</p>
        <p class="text-3xl font-bold text-pink-900">{{ $totalCourse }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-fuchsia-500">
        <p class="text-sm text-gray-500">Total Participant</p>
        <p class="text-3xl font-bold text-pink-900">{{ $totalParticipant }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-pink-400">
        <p class="text-sm text-gray-500">Total User Staff</p>
        <p class="text-3xl font-bold text-pink-900">{{ $totalUser }}</p>
    </div>
</div>

{{-- AKSI CEPAT (FULL CRUD) --}}
<div class="bg-white p-6 rounded-lg shadow mb-8">
    <h3 class="font-semibold text-pink-900 mb-1">Aksi Cepat Administrator</h3>
    <p class="text-xs text-gray-500 mb-4">Anda memiliki hak akses penuh: Create, Read, Update, Delete.</p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('courses.create') }}" class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700 text-sm">+ Tambah Course</a>
        <a href="{{ route('participants.create') }}" class="px-4 py-2 bg-fuchsia-600 text-white rounded hover:bg-fuchsia-700 text-sm">+ Tambah Participant</a>
        <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-pink-500 text-white rounded hover:bg-pink-600 text-sm">Kelola Course</a>
        <a href="{{ route('participants.index') }}" class="px-4 py-2 bg-pink-500 text-white rounded hover:bg-pink-600 text-sm">Kelola Participant</a>
    </div>
</div>

{{-- TABEL PENDAFTAR TERBARU --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b font-semibold text-pink-900 bg-pink-50">5 Pendaftar Terbaru</div>
    <table class="w-full text-sm">
        <thead class="bg-pink-100 text-pink-800 text-left">
            <tr>
                <th class="px-6 py-3">Foto</th>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Course</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($latest as $p)
            <tr class="hover:bg-pink-50">
                <td class="px-6 py-3">
                    <img src="{{ asset('storage/'.$p->foto_path) }}" class="w-10 h-10 rounded-full object-cover border-2 border-pink-300">
                </td>
                <td class="px-6 py-3 font-medium text-pink-900">{{ $p->nama }}</td>
                <td class="px-6 py-3 text-gray-600">{{ $p->email }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 bg-pink-100 text-pink-700 rounded text-xs">{{ $p->course->nama_course ?? '-' }}</span>
                </td>
                <td class="px-6 py-3 text-center">
                    <a href="{{ route('participants.edit', $p) }}" class="text-pink-600 hover:underline">Edit</a>
                    <span class="text-gray-300">|</span>
                    <form action="{{ route('participants.destroy', $p) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada pendaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection