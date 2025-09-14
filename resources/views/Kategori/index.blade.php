@extends('layouts.app')

@section('judul', 'Daftar Kategori - Sistem Perpustakaan')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Kategori</h1>
            <div class="mt-4 sm:mt-0 flex items-center space-x-4">
                <a href="{{ route('kategori.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Tambah Kategori</span>
                </a>
                <a href="{{ route('buku.index') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Manajemen Buku</span>
                </a>
            </div>
        </div>

        <!-- Pencarian -->
        <div class="bg-white rounded-xl p-6 shadow-glow mb-6">
            <form method="GET" action="{{ route('kategori.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-4 search-form">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama atau deskripsi kategori..."
                           class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale">
                    Cari
                </button>
            </form>
        </div>

        <!-- Tabel Kategori -->
        <div class="bg-white rounded-xl shadow-glow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($kategori as $item)
                            <tr class="hover:bg-indigo-50 transition cursor-pointer">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->nama }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->deskripsi ?? 'Tidak ada' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->buku()->count() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('kategori.edit', $item) }}"
                                           class="text-indigo-600 hover:text-indigo-800 hover:underline">Edit</a>
                                        <form action="{{ route('kategori.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Apakah Tuan yakin ingin menghapus kategori {{ $item->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-600">
                                    Tidak ada kategori yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Paginasi -->
            <div class="p-6 border-t border-gray-100">
                {{ $kategori->links('pagination::tailwind') }}
            </div>
        </div>
    </main>

    @if (session('sukses'))
        <meta name="success-message" content="{{ session('sukses') }}">
    @endif
    @if (session('error'))
        <meta name="error-message" content="{{ session('error') }}">
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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

            document.querySelectorAll('table tr.cursor-pointer').forEach(row => {
                row.addEventListener('click', (e) => {
                    if (!e.target.closest('a') && !e.target.closest('button')) {
                        showNotification('Detail kategori diklik', 'info');
                    }
                });
            });

            const searchForm = document.querySelector('.search-form');
            if (searchForm) {
                searchForm.addEventListener('submit', () => {
                    const searchValue = document.querySelector('input[name="search"]').value;
                    if (searchValue) {
                        showNotification(`Mencari: ${searchValue}`, 'info');
                    }
                });
            }

            const bukuButton = document.querySelector('a[href="{{ route('buku.index') }}"]');
            if (bukuButton) {
                bukuButton.addEventListener('click', () => {
                    showNotification('Menuju manajemen buku', 'info');
                });
            }

            const successMessage = document.querySelector('meta[name="success-message"]');
            const errorMessage = document.querySelector('meta[name="error-message"]');
            if (successMessage) {
                showNotification(successMessage.content, 'success');
            } else if (errorMessage) {
                showNotification(errorMessage.content, 'error');
            }
        });
    </script>
@endsection