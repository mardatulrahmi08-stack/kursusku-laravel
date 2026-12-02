@extends('layouts.app')
@section('title', 'Data Participant')

@section('content')
<div class="flex justify-between items-center mb-5">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..."
               class="px-3 py-2 border border-pink-300 rounded text-sm w-64 focus:outline-none focus:border-pink-500">
        <button class="px-4 py-2 bg-pink-600 text-white rounded text-sm hover:bg-pink-700">Cari</button>
    </form>
    <a href="{{ route('participants.create') }}" class="px-4 py-2 bg-fuchsia-600 text-white rounded text-sm hover:bg-fuchsia-700">+ Tambah Participant</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
<table class="w-full text-sm">
    <thead class="bg-pink-100 text-pink-800 text-left">
        <tr>
            <th class="px-4 py-3 w-12">No</th>
            <th class="px-4 py-3">Foto</th>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">No. HP</th>
            <th class="px-4 py-3">Course</th>
            <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody class="divide-y">
        @forelse($participants as $i => $p)
        <tr class="hover:bg-pink-50">
            <td class="px-4 py-3">{{ $participants->firstItem() + $i }}</td>
            <td class="px-4 py-3">
                @if($p->foto_path)
                    <img src="{{ asset('storage/'.$p->foto_path) }}" class="w-11 h-11 rounded object-cover border-2 border-pink-300">
                @else
                    <span class="text-gray-400 text-xs">-</span>
                @endif
            </td>
            <td class="px-4 py-3 font-medium text-pink-900">{{ $p->nama }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $p->email }}</td>
            <td class="px-4 py-3">{{ $p->no_hp ?? '-' }}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-1 bg-pink-100 text-pink-700 rounded text-xs">{{ $p->course->nama_course ?? '-' }}</span>
            </td>
            <td class="px-4 py-3 text-center whitespace-nowrap">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('participants.edit', $p) }}" class="px-2 py-1 bg-pink-500 text-white rounded text-xs hover:bg-pink-600">Edit</a>
                    <form action="{{ route('participants.destroy', $p) }}" method="POST" class="inline"
                          onsubmit="return confirm('Yakin hapus {{ $p->nama }}?')">
                        @csrf @method('DELETE')
                        <button class="px-2 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">Hapus</button>
                    </form>
                @else
                    <span class="text-xs text-gray-400 italic">🔒 Hanya Admin</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">Data belum tersedia.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $participants->links() }}</div>
@endsection