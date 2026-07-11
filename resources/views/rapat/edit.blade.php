@extends('layouts.app')

@section('page-title', 'Edit Jadwal Rapat')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-pramuka">
        <h3 class="text-xl font-bold text-pramuka-700 mb-6">✏️ Edit Jadwal Rapat</h3>

        <form method="POST" action="{{ route('rapat.update', $rapat->id) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" class="input-pramuka" value="{{ old('tanggal', $rapat->tanggal) }}" required>
                    @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Waktu --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Waktu <span class="text-red-500">*</span></label>
                    <input type="time" name="waktu" class="input-pramuka" value="{{ old('waktu', $rapat->waktu) }}" required>
                    @error('waktu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tempat --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Tempat <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat" class="input-pramuka" value="{{ old('tempat', $rapat->tempat) }}" required>
                    @error('tempat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Agenda --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Agenda <span class="text-red-500">*</span></label>
                    <input type="text" name="agenda" class="input-pramuka" value="{{ old('agenda', $rapat->agenda) }}" required>
                    @error('agenda') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('rapat.index') }}" class="btn-outline-pramuka btn-sm">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" class="btn-pramuka btn-sm">
                    <i class="fas fa-save mr-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection