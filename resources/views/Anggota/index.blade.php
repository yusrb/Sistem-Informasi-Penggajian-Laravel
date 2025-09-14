@extends('layouts.app')

@section('judul', 'Daftar Anggota - Sistem Perpustakaan')

@section('konten')
<main class="container mx-auto px-6 py-8 max-w-7xl">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Anggota</h1>
        <div class="mt-4 sm:mt-0 flex items-center space-x-4">
            <a href="{{ route('anggota.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition hover-scale flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span>Tambah Anggota</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-glow mb-6">
        <form method="GET" action="{{ route('anggota.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, email, atau ID anggota..."
                       class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:border-indigo-500">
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID Anggota</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($anggota as $item)
                        <tr class="transition cursor-pointer" onclick="window.location='{{ route('anggota.show', $item) }}'">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if ($item->user->foto)
                                    <img src="{{ Storage::url($item->user->foto) }}" alt="{{ $item->user->nama }}" class="h-10 w-10 rounded-full object-cover">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-lg font-semibold">
                                        {{ substr($item->user->nama, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->id_anggota }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->user->nama }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($item->user->role) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex space-x-2">
                                    <a href="{{ route('anggota.edit', $item) }}"
                                       class="text-indigo-600 hover:text-indigo-800 hover:underline">
                                        Edit
                                    </a>
                                    <form action="{{ route('anggota.destroy', $item) }}" method="POST" class="inline"
                                          onsubmit="event.stopPropagation(); return confirm('Apakah yakin ingin menghapus anggota {{ $item->user->nama }}?');">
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-600">
                                Tidak ada anggota yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-100">
            {{ $anggota->links('pagination::tailwind') }}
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
                    if (!e.target.closest('a') && !e.target.closest('button') && !e.target.closest('form')) {
                        showNotification('Menuju detail anggota', 'info');
                    }
                });
            });

            const searchForm = document.querySelector('form');
            if (searchForm) {
                searchForm.addEventListener('submit', () => {
                    const searchValue = document.querySelector('input[name="search"]').value;
                    if (searchValue) {
                        showNotification(`Mencari anggota: ${searchValue}`, 'info');
                    }
                });
            }

            @if (session('success'))
                showNotification('{{ session('success') }}', 'success');
            @elseif (session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
        });
    </script>
@endsection