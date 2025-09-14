@extends('layouts.app')

@section('judul', 'Tambah Buku')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Tambah Buku Baru</h1>
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-glow">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-600 mb-2">Judul</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('judul') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="penulis" class="block text-sm font-semibold text-gray-600 mb-2">Penulis</label>
                    <input type="text" name="penulis" id="penulis" value="{{ old('penulis') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('penulis') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kategori_id" class="block text-sm font-semibold text-gray-600 mb-2">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stok" class="block text-sm font-semibold text-gray-600 mb-2">Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 1) }}" min="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('stok') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-600 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gambar" class="block text-sm font-semibold text-gray-600 mb-2">Gambar Sampul</label>
                    <input type="file" name="gambar" id="gambar" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('gambar') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('buku.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition inline-block text-center">
                    Kembali
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Buku
                </button>
            </div>
        </form>
    </main>
@endsection