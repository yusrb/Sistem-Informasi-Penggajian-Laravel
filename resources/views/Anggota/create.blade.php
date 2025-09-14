@extends('layouts.app')

@section('judul', 'Tambah Anggota - Sistem Perpustakaan')

@section('konten')
<main class="container mx-auto px-6 py-8 max-w-7xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Tambah Anggota Baru</h1>
    <form action="{{ route('anggota.store') }}" method="POST" class="bg-white rounded-xl p-6 shadow-glow" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-600 mb-2">Nama</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                @error('nama') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-600 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="role" class="block text-sm font-semibold text-gray-600 mb-2">Role</label>
                <select name="role" id="role" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                    <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="foto" class="block text-sm font-semibold text-gray-600 mb-2">Foto (opsional)</label>
                <input type="file" name="foto" id="foto" class="w-full border border-gray-200 rounded-lg px-4 py-2" accept="image/jpeg,image/png,image/jpg">
                @error('foto') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-600 mb-2">Password</label>
                <input type="password" name="password" id="password" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
                @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-600 mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500" required>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('anggota.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition inline-block text-center">
                Kembali
            </a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Simpan Anggota
            </button>
        </div>
    </form>
</main>
@endsection