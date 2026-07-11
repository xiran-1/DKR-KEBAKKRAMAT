@extends('layouts.app')

@section('page-title', 'Daftar Anggota')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-pramuka-700">📋 Daftar Anggota</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('anggota.create') }}" class="btn-pramuka btn-sm">
                <i class="fas fa-user-plus mr-2"></i> Tambah Anggota
            </a>
        @endif
    </div>

    <div class="card-pramuka overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-pramuka-200">
                <thead class="bg-pramuka-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Foto</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Jabatan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Tgl Lahir</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Alamat</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">No HP</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Role</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-4 py-3 text-left text-xs font-medium text-pramuka-700 uppercase tracking-wider">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-pramuka-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-pramuka-50 transition">
                        <td class="px-4 py-3">
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto {{ $user->name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-pramuka-100 flex items-center justify-center text-pramuka-600 font-bold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-pramuka-700">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $user->jabatan }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $user->tgl_lahir ?? '-' }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $user->alamat ?? '-' }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $user->no_hp ?? '-' }}</td>
                        <td class="px-4 py-3 text-pramuka-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('anggota.edit', ['anggota' => $user->id]) }}" class="btn-outline-pramuka btn-xs">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('anggota.destroy', ['anggota' => $user->id]) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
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
                        <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="px-4 py-8 text-center text-gray-400">
                            <i class="fas fa-users text-3xl block mb-2"></i>
                            Belum ada anggota terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection