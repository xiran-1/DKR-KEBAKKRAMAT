@extends('layouts.app')

@section('page-title', '📅 Jadwal Rapat')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-pramuka-700">📋 Daftar Jadwal Rapat</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('rapat.create') }}" class="btn-pramuka btn-sm">
                <i class="fas fa-plus mr-2"></i> Tambah Rapat
            </a>
        @endif
    </div>

    <div class="card-pramuka overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-pramuka-200">
                <thead class="bg-pramuka-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Waktu</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Tempat</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Agenda</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-pramuka-100">
                    @forelse($rapats as $key => $rapat)
                    <tr class="hover:bg-pramuka-50 transition">
                        <td class="px-4 py-3 text-pramuka-600">{{ $key + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-pramuka-700">
                            {{ \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('l, d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $rapat->waktu }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $rapat->tempat }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $rapat->agenda }}</td>
                        @if(auth()->user()->isAdmin())
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('rapat.edit', $rapat->id) }}" class="btn-outline-pramuka btn-xs">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('rapat.destroy', $rapat->id) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus jadwal rapat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-xs">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="px-4 py-8 text-center text-gray-400">
                            <i class="fas fa-calendar-times text-3xl block mb-2"></i>
                            Belum ada jadwal rapat terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection