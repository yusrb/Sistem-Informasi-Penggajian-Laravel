@extends('layouts.app')

@section('judul', 'Daftar Peminjaman - Sistem Perpustakaan')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Peminjaman</h1>
            <div class="mt-4 sm:mt-0 flex items-center space-x-4">
                <a href="{{ route('peminjaman.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Tambah Peminjaman</span>
                </a>
            </div>
        </div>

        <!-- Form Pencarian -->
        <div class="bg-white rounded-xl p-6 shadow-glow mb-6">
            <form method="GET" action="{{ route('peminjaman.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul buku atau nama anggota..."
                           class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale">
                    Cari
                </button>
            </form>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="bg-white rounded-xl shadow-glow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($peminjaman as $item)
                            <tr class="transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->buku->judul }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->anggota->user->nama }} ({{ $item->anggota->id_anggota }})</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="{{ $item->status == 'dipinjam' ? 'text-yellow-600' : ($item->status == 'tersedia' ? 'text-green-600' : 'text-red-600') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if ($item->status == 'dipinjam')
                                        <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST"
                                              class="inline form-kembalikan"
                                              onsubmit="event.stopPropagation(); return confirm('Apakah Tuan yakin ingin mengembalikan buku {{ $item->buku->judul }}?');">
                                            @csrf
                                            <button type="submit"
                                                    onclick="event.stopPropagation()"
                                                    class="text-green-600 hover:text-green-800 hover:underline">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-600">
                                    Tidak ada peminjaman yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-100">
                {{ $peminjaman->links('pagination::tailwind') }}
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Fungsi notifikasi manis
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-xl shadow-lg z-50 transition-all duration-500 transform translate-x-full max-w-sm border`;
                const colors = {
                    success: 'bg-green-50 text-green-700 border-green-200',
                    error: 'bg-red-50 text-red-700 border-red-200',
                    warning: 'bg-yellow-50 text-yellow-700 border-yellow-200',
                    info: 'bg-indigo-50 text-indigo-700 border-indigo-200'
                };
                notification.classList.add(...colors[type].split(' '));
                notification.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm">${message}</span>
                    </div>
                `;
                document.body.appendChild(notification);
                setTimeout(() => notification.classList.remove('translate-x-full'), 100);
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => notification.remove(), 500);
                }, 4000);
            }

            const pinjamButton = document.querySelector('a[href="{{ route('peminjaman.create') }}"]');
            if (pinjamButton) {
                pinjamButton.addEventListener('click', () => {
                    showNotification('Menuju form peminjaman', 'info');
                });
            }

            // Form Cari
            const searchForm = document.querySelector('form[action="{{ route('peminjaman.index') }}"]');
            if (searchForm) {
                searchForm.addEventListener('submit', () => {
                    const searchValue = document.querySelector('input[name="search"]').value;
                    if (searchValue) {
                        showNotification(`Mencari peminjaman: ${searchValue}`, 'info');
                    }
                });
            }

            // Form Kembalikan
            document.querySelectorAll('.form-kembalikan').forEach(form => {
                form.addEventListener('submit', () => {
                    showNotification('Mengembalikan buku', 'success');
                });
            });

            // Notifikasi dari session
            @if (session('success'))
                showNotification('{{ session('success') }}', 'success');
            @elseif (session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
        });
    </script>
@endsection