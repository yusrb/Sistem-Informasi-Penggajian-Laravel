@extends('layouts.app')

@section('judul', 'Tambah Peminjaman')

@section('konten')
<main class="container mx-auto px-6 py-8 max-w-3xl">
    <h1 class="text-2xl font-bold mb-6">Form Peminjaman</h1>

    @if(session('error'))
        <div class="bg-red-200 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($buku->isEmpty())
        <div class="bg-yellow-200 text-yellow-700 p-3 rounded mb-4">
            Tidak ada buku tersedia untuk dipinjam saat ini.
        </div>
    @endif

    @if($anggota->isEmpty())
        <div class="bg-yellow-200 text-yellow-700 p-3 rounded mb-4">
            Tidak ada anggota tersedia untuk peminjaman saat ini.
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="id_buku" class="block font-medium">Pilih Buku</label>
            <select name="id_buku" id="id_buku" class="w-full border rounded p-2">
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $item)
                    @if($item->stok > 0)
                        <option value="{{ $item->id }}">{{ $item->judul }} (stok: {{ $item->stok }})</option>
                    @endif
                @endforeach
            </select>
            @error('id_buku') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="id_anggota" class="block font-medium">Pilih Anggota</label>
            <select name="id_anggota" id="id_anggota" class="w-full border rounded p-2">
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggota as $item)
                    <option value="{{ $item->id }}">{{ $item->user->nama }} ({{ $item->id_anggota }})</option>
                @endforeach
            </select>
            @error('id_anggota') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="tanggal_pinjam" class="block font-medium">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="w-full border rounded p-2">
            @error('tanggal_pinjam') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</main>
@endsection