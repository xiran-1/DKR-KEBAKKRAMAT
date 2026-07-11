@extends('layouts.app')

@section('page-title', 'Edit Anggota')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-pramuka">
        <h3 class="text-xl font-bold text-pramuka-700 mb-6">✏️ Edit Anggota</h3>

        {{-- PERBAIKAN: action pakai array eksplisit --}}
        <form method="POST" action="{{ route('anggota.update', ['anggota' => $anggota->id]) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="input-pramuka" value="{{ old('name', $anggota->name) }}" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" class="input-pramuka" value="{{ old('username', $anggota->username) }}" required>
                    @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Password (opsional) -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Password Baru <span class="text-gray-400 text-xs">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="input-pramuka" placeholder="Isi jika ingin ubah password">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="input-pramuka" value="{{ old('email', $anggota->email) }}" required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jabatan -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                    <select name="jabatan" class="input-pramuka" required>
                        <option value="Ketua" {{ old('jabatan', $anggota->jabatan) == 'Ketua' ? 'selected' : '' }}>Ketua</option>
                        <option value="Wakil Ketua" {{ old('jabatan', $anggota->jabatan) == 'Wakil Ketua' ? 'selected' : '' }}>Wakil Ketua</option>
                        <option value="Sekretaris" {{ old('jabatan', $anggota->jabatan) == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                        <option value="Bendahara" {{ old('jabatan', $anggota->jabatan) == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                        <option value="Anggota" {{ old('jabatan', $anggota->jabatan) == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                    </select>
                    @error('jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="input-pramuka" value="{{ old('tgl_lahir', $anggota->tgl_lahir) }}">
                    @error('tgl_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" class="input-pramuka" value="{{ old('alamat', $anggota->alamat) }}">
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">No HP</label>
                    <input type="text" name="no_hp" class="input-pramuka" value="{{ old('no_hp', $anggota->no_hp) }}">
                    @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('anggota.index') }}" class="btn-outline-pramuka btn-sm">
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