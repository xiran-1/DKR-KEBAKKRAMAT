@extends('layouts.app')
@section('page-title', 'Edit Program Kerja')
@section('content')
<div class="card-pramuka max-w-2xl">
    <h3 class="font-bold text-lg text-pramuka-700 mb-4">Edit Program Kerja</h3>
    <form method="POST" action="{{ route('program-kerja.update', $programKerja) }}">
        @csrf @method('PUT')
        <div class="space-y-3">
            <div><label class="text-sm font-semibold text-pramuka-700">Nama</label><input type="text" name="nama" class="input-pramuka" value="{{ old('nama', $programKerja->nama) }}" required></div>
            <div><label class="text-sm font-semibold text-pramuka-700">Deskripsi</label><textarea name="deskripsi" class="input-pramuka" rows="2">{{ old('deskripsi', $programKerja->deskripsi) }}</textarea></div>
            <div><label class="text-sm font-semibold text-pramuka-700">Tanggal</label><input type="date" name="tanggal" class="input-pramuka" value="{{ old('tanggal', $programKerja->tanggal) }}" required></div>
            <div><label class="text-sm font-semibold text-pramuka-700">Penanggung Jawab</label><input type="text" name="penanggung_jawab" class="input-pramuka" value="{{ old('penanggung_jawab', $programKerja->penanggung_jawab) }}" required></div>
            <div><label class="text-sm font-semibold text-pramuka-700">Status</label>
                <select name="status" class="input-pramuka">
                    <option value="Rencana" {{ old('status', $programKerja->status)=='Rencana' ? 'selected' : '' }}>Rencana</option>
                    <option value="Berjalan" {{ old('status', $programKerja->status)=='Berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="Selesai" {{ old('status', $programKerja->status)=='Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-5">
            <a href="{{ route('program-kerja.index') }}" class="btn-outline-pramuka btn-sm">Batal</a>
            <button type="submit" class="btn-pramuka btn-sm">Update</button>
        </div>
    </form>
</div>
@endsection