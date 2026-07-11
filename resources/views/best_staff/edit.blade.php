@extends('layouts.app')

@section('page-title', 'Edit Best Staff')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-pramuka">
        <h3 class="text-xl font-bold text-pramuka-700 mb-6">✏️ Edit Best Staff</h3>

        <form method="POST" action="{{ route('best-staff.update', $bestStaff->id) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                {{-- Pilih Anggota --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Pilih Anggota <span class="text-red-500">*</span></label>
                    <select name="user_id" class="input-pramuka" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $bestStaff->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->jabatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Bulan --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Bulan <span class="text-red-500">*</span></label>
                    <input type="month" name="bulan" class="input-pramuka" value="{{ old('bulan', $bestStaff->bulan) }}" required>
                    @error('bulan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Keterangan --}}
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Keterangan <span class="text-red-500">*</span></label>
                    <input type="text" name="keterangan" class="input-pramuka" value="{{ old('keterangan', $bestStaff->keterangan) }}" placeholder="Mis: Staff teraktif bulan ini" required>
                    @error('keterangan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('best-staff.index') }}" class="btn-outline-pramuka btn-sm">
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