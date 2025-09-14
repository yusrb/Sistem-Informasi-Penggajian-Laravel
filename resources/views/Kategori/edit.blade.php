@extends('layouts.app')

@section('judul', 'Edit Kategori - Sistem Perpustakaan')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Kategori</h1>
        <form action="{{ route('kategori.update', $kategori) }}" method="POST" class="bg-white rounded-xl p-6 shadow-glow">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-600 mb-2">Nama Kategori</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kategori->nama) }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('nama') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-600 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition hover-scale">Perbarui Kategori</button>
            </div>
        </form>
    </main>

    @if (session('sukses'))
        <meta name="success-message" content="{{ session('sukses') }}">
    @endif
    @if (session('error'))
        <meta name="error-message" content="{{ session('error') }}">
    @endif
@endsection