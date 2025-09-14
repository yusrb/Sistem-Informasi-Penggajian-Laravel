@extends('layouts.app')

@section('judul', 'Status Denda - Sistem Perpustakaan')

@section('konten')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Status Denda, {{ auth()->user()->nama }} ({{ auth()->user()->anggota->id_anggota }})
    </h2>
    <p class="text-gray-600 mb-6">Lihat denda peminjaman Anda, <span class="font-semibold">{{ now()->format('d F Y H:i') }} WIB</span></p>

    <!-- Notifications -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="mb-6">
        <form method="GET" action="{{ route('denda.index') }}" class="flex items-center">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                   placeholder="Cari berdasarkan judul buku...">
            <button type="submit"
                    class="ml-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Fines Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Judul Buku</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Hari Telat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Denda</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($peminjaman->filter(function($item) { return ($item->tanggal_jatuh_tempo ?? $item->tanggal_pinjam->addDays(7))->isPast() && !$item->tanggal_kembali; }) as $item)
                    @php
                        $daysOverdue = ($item->tanggal_jatuh_tempo ?? $item->tanggal_pinjam->addDays(7))->diffInDays(now());
                        $fine = $daysOverdue * 1000; // Rp 1,000/day
                    @endphp
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-semibold">
                                    {{ substr($item->buku->judul, 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <a href="{{ route('peminjaman.show', $item->id) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                        {{ $item->buku->judul }}
                                    </a>
                                    <div class="text-xs text-gray-500">{{ $item->buku->penulis }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $item->tanggal_pinjam->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ ($item->tanggal_jatuh_tempo ?? $item->tanggal_pinjam->addDays(7))->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $daysOverdue }} hari
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Rp {{ number_format($fine, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            Tidak ada denda saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $peminjaman->links('pagination::tailwind') }}
        <div class="mt-4 text-sm text-gray-600">
            Catatan: Denda dihitung sebesar Rp 1.000 per hari keterlambatan.
        </div>
    </div>
</div>
@endsection