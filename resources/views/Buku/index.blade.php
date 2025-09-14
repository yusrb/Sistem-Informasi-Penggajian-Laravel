@extends('layouts.app')

@section('judul', 'Daftar Buku - Sistem Perpustakaan')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Buku</h1>
            @auth
            @if (Auth::user()->role === 'admin')
            <div class="mt-4 sm:mt-0 flex items-center space-x-4">
                <a href="{{ route('buku.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Tambah Buku</span>
                </a>
                <a href="{{ route('kategori.index') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                    </svg>
                    <span>Manajemen Kategori</span>
                </a>
            </div>
            @endif
            @endauth
        </div>

        <div class="bg-white rounded-xl p-6 shadow-glow mb-6">
            <form method="GET" action="{{ route('buku.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul, penulis, atau kategori..."
                           class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <select name="kategori_id" class="border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale">
                    Cari
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-glow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Gambar</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Penulis</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            @auth
                            @if (Auth::user()->role === 'admin')
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            @endif
                            @endauth
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($buku as $item)
                            <tr class="transition cursor-pointer" onclick="window.location='{{ route('buku.show', $item) }}'">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img class="h-16 w-12 object-cover rounded-lg"
                                         src="{{ $item->gambar ? asset('storage/' . $item->gambar) : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787' }}"
                                         alt="{{ $item->judul }}"
                                         onerror="this.src='https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787'; this.onerror=null;">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->judul }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->penulis }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->kategori->nama ?? 'Tanpa Kategori' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->stok }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm {{ $item->stok == 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $item->stok == 0 ? 'Dipinjam' : 'Tersedia' }}
                                </td>
                                @auth
                                @if (Auth::user()->role === 'admin')
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('buku.edit', $item) }}"
                                           onclick="event.stopPropagation()"
                                           class="text-indigo-600 hover:text-indigo-800 hover:underline">
                                            Edit
                                        </a>
                                        <form action="{{ route('buku.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="event.stopPropagation(); return confirm('Apakah Tuan yakin ingin menghapus buku {{ $item->judul }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="event.stopPropagation()"
                                                    class="text-red-600 hover:text-red-800 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user() && Auth::user()->role === 'admin' ? 7 : 6 }}" class="px-6 py-4 text-center text-sm text-gray-600">
                                    Tidak ada buku yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-100">
                {{ $buku->links('pagination::tailwind') }}
            </div>
        </div>
    </main>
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
                        showNotification('Menuju detail buku', 'info');
                    }
                });
            });

            const searchForm = document.querySelector('form');
            if (searchForm) {
                searchForm.addEventListener('submit', () => {
                    const searchValue = document.querySelector('input[name="search"]').value;
                    const kategoriValue = document.querySelector('select[name="kategori_id"]').value;
                    if (searchValue || kategoriValue) {
                        showNotification(`Mencari: ${searchValue || 'Semua'} di kategori ${kategoriValue ? 'terpilih' : 'Semua'}`, 'info');
                    }
                });
            }

            @if (Auth::user() && Auth::user()->role === 'admin')
            const kategoriButton = document.querySelector('a[href="{{ route('kategori.index') }}"]');
            if (kategoriButton) {
                kategoriButton.addEventListener('click', () => {
                    showNotification('Menuju manajemen kategori', 'info');
                });
            }
            @endif

            @if (session('sukses'))
                showNotification('{{ session('sukses') }}', 'success');
            @elseif (session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
        });
    </script>
@endsection