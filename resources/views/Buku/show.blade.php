@extends('layouts.app')

@section('judul', '{{ $buku->judul }} - Sistem Perpustakaan')

@section('konten')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Detail Buku</h1>
            <div class="mt-4 sm:mt-0 flex items-center space-x-4">
                <a href="{{ route('buku.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>
                @auth
                @if (Auth::user()->role === 'admin')
                <a href="{{ route('buku.edit', $buku) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit Buku</span>
                </a>
                @endif
                @if (Auth::user()->role === 'anggota')
                <form action="{{ route('wishlist.store') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="id_buku" value="{{ $buku->id }}">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Tambah ke Wishlist</span>
                    </button>
                </form>
                @endif
                @endauth
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-glow mb-6">
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <img class="w-full h-64 object-cover rounded-lg"
                         src="{{ $buku->gambar ? asset('storage/' . $buku->gambar) : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787' }}"
                         alt="{{ $buku->judul }}"
                         onerror="this.src='https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787'; this.onerror=null;">
                </div>
                <div class="md:w-2/3">
                    <h2 class="text-2xl font-semibold text-gray-900">{{ $buku->judul }}</h2>
                    <p class="text-sm text-gray-600 mt-1">Penulis: {{ $buku->penulis }}</p>
                    <p class="text-sm text-gray-600 mt-1">Kategori: {{ $buku->kategori->nama ?? 'Tanpa Kategori' }}</p>
                    <p class="text-sm text-gray-600 mt-1">Stok: {{ $buku->stok }}</p>
                    <p class="text-sm mt-1 {{ $buku->stok == 0 || $buku->dipinjam ? 'text-red-600' : 'text-green-600' }}">
                        Status: {{ $buku->stok == 0 ? 'Habis' : ($buku->dipinjam ? 'Dipinjam' : 'Tersedia') }}
                    </p>
                    <div class="mt-4">
                        <h3 class="text-lg font-medium text-gray-900">Deskripsi</h3>
                        <p class="text-sm text-gray-600 mt-2">{{ $buku->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($sameAuthorBooks->isNotEmpty())
        <div class="mt-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Lainnya dari Penulis</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($sameAuthorBooks as $book)
                <a href="{{ route('buku.show', $book) }}" class="block bg-white rounded-xl shadow-glow p-4 hover:bg-indigo-50 transition" onclick="showNotification('Menuju detail buku', 'info')">
                    <img class="w-full h-40 object-cover rounded-lg mb-3"
                         src="{{ $book->gambar ? asset('storage/' . $book->gambar) : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787' }}"
                         alt="{{ $book->judul }}"
                         onerror="this.src='https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787'; this.onerror=null;">
                    <h3 class="text-sm font-semibold text-gray-900 truncate">{{ $book->judul }}</h3>
                    <p class="text-xs text-gray-600 mt-1">Penulis: {{ $book->penulis }}</p>
                    <p class="text-xs text-gray-600">Kategori: {{ $book->kategori->nama ?? 'Tanpa Kategori' }}</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        @if ($relatedBooks->isNotEmpty())
        <div class="mt-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Buku Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($relatedBooks as $book)
                <a href="{{ route('buku.show', $book) }}" class="block bg-white rounded-xl shadow-glow p-4 hover:bg-indigo-50 transition" onclick="showNotification('Menuju detail buku', 'info')">
                    <img class="w-full h-40 object-cover rounded-lg mb-3"
                         src="{{ $book->gambar ? asset('storage/' . $book->gambar) : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787' }}"
                         alt="{{ $book->judul }}"
                         onerror="this.src='https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=2787'; this.onerror=null;">
                    <h3 class="text-sm font-semibold text-gray-900 truncate">{{ $book->judul }}</h3>
                    <p class="text-xs text-gray-600 mt-1">Penulis: {{ $book->penulis }}</p>
                    <p class="text-xs text-gray-600">Kategori: {{ $book->kategori->nama ?? 'Tanpa Kategori' }}</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif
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

            const backButton = document.querySelector('a[href="{{ route('buku.index') }}"]');
            if (backButton) {
                backButton.addEventListener('click', () => {
                    showNotification('Kembali ke daftar buku', 'info');
                });
            }

            @auth
            @if (Auth::user()->role === 'admin')
            const editButton = document.querySelector('a[href="{{ route('buku.edit', $buku) }}"]');
            if (editButton) {
                editButton.addEventListener('click', () => {
                    showNotification('Menuju edit buku', 'info');
                });
            }
            @endif
            @if (Auth::user()->role === 'anggota')
            const wishlistButton = document.querySelector('form[action="{{ route('wishlist.store') }}"] button');
            if (wishlistButton) {
                wishlistButton.addEventListener('click', () => {
                    showNotification('Menambahkan buku ke wishlist', 'info');
                });
            }
            @endif
            @endauth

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