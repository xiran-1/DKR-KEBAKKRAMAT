@extends('layouts.app')

@section('page-title', '⭐ Best Staff')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-pramuka-700">⭐ Daftar Best Staff</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('best-staff.create') }}" class="btn-pramuka btn-sm">
                <i class="fas fa-plus mr-2"></i> Tambah Best Staff
            </a>
        @endif
    </div>

    <div class="card-pramuka overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-pramuka-200">
                <thead class="bg-pramuka-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Jabatan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Bulan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Keterangan</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-pramuka-100">
                    @forelse($bestStaffs as $bs)
                    <tr class="hover:bg-pramuka-50 transition">
                        <td class="px-4 py-3 font-medium text-pramuka-700">{{ $bs->user->name }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $bs->user->jabatan }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ \Carbon\Carbon::parse($bs->bulan . '-01')->translatedFormat('F Y') }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $bs->keterangan }}</td>
                        @if(auth()->user()->isAdmin())
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('best-staff.edit', $bs->id) }}" class="btn-outline-pramuka btn-xs">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('best-staff.destroy', $bs->id) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus Best Staff ini?')">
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
                        <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="px-4 py-8 text-center text-gray-400">
                            <i class="fas fa-star text-3xl block mb-2"></i>
                            Belum ada Best Staff terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection