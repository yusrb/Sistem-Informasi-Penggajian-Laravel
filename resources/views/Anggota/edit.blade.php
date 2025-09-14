@extends('layouts.app')

@section('judul', 'Edit Anggota')

@section('konten')
<main class="container mx-auto px-6 py-8 max-w-7xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Anggota</h1>
    <form action="{{ route('anggota.update', $anggota) }}" method="POST" class="bg-white rounded-xl p-6 shadow-glow" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-600 mb-2">Nama</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $anggota->user->nama) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                @error('nama') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-600 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $anggota->user->email) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="id_anggota" class="block text-sm font-semibold text-gray-600 mb-2">ID Anggota</label>
                <input type="text" name="id_anggota" id="id_anggota" value="{{ old('id_anggota', $anggota->id_anggota) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 bg-gray-100" readonly>
            </div>
            <div>
                <label for="role" class="block text-sm font-semibold text-gray-600 mb-2">Role</label>
                <select name="role" id="role" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                    <option value="anggota" {{ old('role', $anggota->user->role) == 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="admin" {{ old('role', $anggota->user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="foto" class="block text-sm font-semibold text-gray-600 mb-2">Foto (opsional)</label>
                <input type="file" name="foto" id="foto" class="w-full border border-gray-200 rounded-lg px-4 py-2" accept="image/jpeg,image/png,image/jpg">
                @if ($anggota->user->foto)
                    <div class="mt-2">
                        <img src="{{ Storage::url($anggota->user->foto) }}" alt="{{ $anggota->user->nama }}" class="h-20 w-20 rounded-full object-cover">
                    </div>
                @endif
                @error('foto') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('anggota.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition inline-block text-center">
                Kembali
            </a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Update Anggota
            </button>
        </div>
    </form>
</main>
@endsection