@extends('layouts.app')

@section('judul', 'Edit Buku')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Buku</h1>
        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl p-6 shadow-glow">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-600 mb-2">Judul</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('judul') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="penulis" class="block text-sm font-semibold text-gray-600 mb-2">Penulis</label>
                    <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $buku->penulis) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('penulis') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kategori_id" class="block text-sm font-semibold text-gray-600 mb-2">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stok" class="block text-sm font-semibold text-gray-600 mb-2">Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', $buku->stok) }}" min="0" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('stok') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-600 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gambar" class="block text-sm font-semibold text-gray-600 mb-2">Gambar Sampul</label>
                    <input type="file" name="gambar" id="gambar" class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                    @error('gambar') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    @if ($buku->gambar)
                        <p class="text-xs text-gray-500 mt-2">Sampul sekarang:</p>
                        <img src="{{ asset('storage/' . $buku->gambar) }}" alt="Sampul Buku" class="h-32 mt-1 rounded-lg shadow">
                    @endif
                </div>
            </div>
            <div class="mt-6 flex space-x-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition hover-scale">
                    Update Buku
                </button>
                <a href="{{ route('buku.index') }}" class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition hover-scale">
                    Batal
                </a>
            </div>
        </form>
    </main>
@endsection