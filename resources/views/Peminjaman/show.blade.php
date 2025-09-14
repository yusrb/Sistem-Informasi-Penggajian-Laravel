@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Detail Peminjaman</h2>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Judul Buku</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->buku->judul }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Peminjam</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->anggota->nama }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Tanggal Pinjam</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Jatuh Tempo</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ ($peminjaman->tanggal_jatuh_tempo ?? $peminjaman->tanggal_pinjam->addDays(7))->format('d M Y') }}
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Tanggal Kembali</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d M Y') : '-' }}
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm">
                            @if ($peminjaman->tanggal_kembali)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Dikembalikan</span>
                            @elseif (($peminjaman->tanggal_jatuh_tempo ?? $peminjaman->tanggal_pinjam->addDays(7))->isPast())
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Telat</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Dipinjam</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Denda</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if ($fine > 0)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Rp {{ number_format($fine, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Tidak ada denda
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>
                @if (Auth::user()->role === 'admin' && !$peminjaman->tanggal_kembali)
                    <form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" method="POST" class="mt-6">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            Kembalikan Buku
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ url()->previous() }}" class="text-indigo-600 hover:text-indigo-800">Kembali</a>
        </div>
    </div>
@endsection