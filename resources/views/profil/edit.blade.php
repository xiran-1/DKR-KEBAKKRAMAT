@extends('layouts.app')

@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Card Utama --}}
    <div class="card-pramuka">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-20 h-20 rounded-full bg-pramuka-100 flex items-center justify-center text-3xl text-pramuka-600 font-bold overflow-hidden">
                @if(auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto Profil" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>
            <div>
                <h2 class="text-2xl font-bold text-pramuka-700">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-pramuka-500">{{ auth()->user()->jabatan }} • {{ strtoupper(auth()->user()->role) }}</p>
            </div>
        </div>

        {{-- Grid 2 Kolom --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 bg-pramuka-50 rounded-lg">
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Nama Lengkap</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->name }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Username</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->username }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Jabatan</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->jabatan }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Role</p>
                <p class="font-semibold text-pramuka-700">{{ strtoupper(auth()->user()->role) }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Tanggal Lahir</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->tgl_lahir ?? '-' }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">No HP</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->no_hp ?? '-' }}</p>
            </div>
            <div class="p-4 md:col-span-2">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Alamat</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->alamat ?? '-' }}</p>
            </div>
            <div class="p-4 md:col-span-2">
                <p class="text-xs text-pramuka-500 uppercase tracking-wider">Email</p>
                <p class="font-semibold text-pramuka-700">{{ auth()->user()->email }}</p>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex flex-wrap gap-3 border-t border-pramuka-100 pt-4">
            <button onclick="toggleEditForm()" class="btn-pramuka btn-sm">
                <i class="fas fa-edit mr-1"></i> Edit Biodata & Profil
            </button>
            <button onclick="toggleFotoForm()" class="btn-outline-pramuka btn-sm">
                <i class="fas fa-camera mr-1"></i> Ganti Foto
            </button>
        </div>
    </div>

    {{-- FORM EDIT BIODATA (hidden) --}}
    <div id="editForm" class="card-pramuka mt-6" style="display:none;">
        <h3 class="text-lg font-bold text-pramuka-700 mb-4">✏️ Edit Biodata</h3>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="input-pramuka" value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                    <input type="text" name="jabatan" class="input-pramuka" value="{{ old('jabatan', auth()->user()->jabatan) }}" required>
                    @error('jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="input-pramuka" value="{{ old('tgl_lahir', auth()->user()->tgl_lahir) }}">
                    @error('tgl_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">No HP</label>
                    <input type="text" name="no_hp" class="input-pramuka" value="{{ old('no_hp', auth()->user()->no_hp) }}">
                    @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" class="input-pramuka" value="{{ old('alamat', auth()->user()->alamat) }}">
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="input-pramuka" value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-pramuka-700 mb-1">Password Baru <span class="text-gray-400 text-xs">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="input-pramuka" placeholder="Isi jika ingin ubah password">
                    <input type="password" name="password_confirmation" class="input-pramuka mt-2" placeholder="Konfirmasi password baru">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="toggleEditForm()" class="btn-outline-pramuka btn-sm">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="submit" class="btn-pramuka btn-sm">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- FORM UPLOAD FOTO (hidden) --}}
    <div id="fotoForm" class="card-pramuka mt-6" style="display:none;">
        <h3 class="text-lg font-bold text-pramuka-700 mb-4">📷 Ganti Foto Profil</h3>
        <form method="POST" action="{{ route('profile.foto') }}" enctype="multipart/form-data">
            @csrf
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <input type="file" name="foto" accept="image/*" class="block w-full text-sm text-pramuka-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-pramuka-100 file:text-pramuka-700 hover:file:bg-pramuka-200" required>
                    <p class="text-xs text-pramuka-400 mt-1">Maksimal 500KB, format JPG/PNG</p>
                    @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-pramuka btn-sm">
                    <i class="fas fa-upload mr-1"></i> Upload
                </button>
                <button type="button" onclick="toggleFotoForm()" class="btn-outline-pramuka btn-sm">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function toggleEditForm() {
        const form = document.getElementById('editForm');
        const fotoForm = document.getElementById('fotoForm');
        if (form.style.display === 'none') {
            form.style.display = 'block';
            fotoForm.style.display = 'none';
        } else {
            form.style.display = 'none';
        }
    }

    function toggleFotoForm() {
        const form = document.getElementById('fotoForm');
        const editForm = document.getElementById('editForm');
        if (form.style.display === 'none') {
            form.style.display = 'block';
            editForm.style.display = 'none';
        } else {
            form.style.display = 'none';
        }
    }

    // Jika ada error validasi, tampilkan form yang sesuai
    @if($errors->any())
        @if($errors->has('foto'))
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('fotoForm').style.display = 'block';
            });
        @else
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('editForm').style.display = 'block';
            });
        @endif
    @endif
</script>
@endsection