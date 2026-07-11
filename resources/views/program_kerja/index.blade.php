@extends('layouts.app')
@section('page-title', '📋 Program Kerja')
@section('content')
<div class="card-pramuka">
    <div class="flex flex-wrap justify-between items-center mb-4">
        <h3 class="font-bold text-lg text-pramuka-700">Daftar Program Kerja</h3>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('program-kerja.create') }}" class="btn-pramuka btn-sm"><i class="fas fa-plus mr-1"></i>Tambah</a>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr><th>Nama</th><th>Deskripsi</th><th>Tanggal</th><th>PJ</th><th>Status</th>@if(auth()->user()->isAdmin())<th>Aksi</th>@endif</tr>
            </thead>
            <tbody>
                @forelse($programs as $pk)
                <tr>
                    <td>{{ $pk->nama }}</td><td>{{ $pk->deskripsi }}</td><td>{{ $pk->tanggal }}</td>
                    <td>{{ $pk->penanggung_jawab }}</td><td>{{ $pk->status }}</td>
                    @if(auth()->user()->isAdmin())
                    <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('program-kerja.edit', $pk) }}" class="btn-outline-pramuka btn-xs mr-1"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('program-kerja.destroy', $pk) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-gray-500 py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection