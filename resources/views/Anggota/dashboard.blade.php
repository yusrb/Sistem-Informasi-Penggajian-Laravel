@extends('layouts.app')

@section('judul', 'Dashboard - Sistem Perpustakaan')

@section('konten')
<main class="container mx-auto px-4 py-8 max-w-7xl">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center space-x-4">
                @if (auth()->user()->foto)
                    <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->nama }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-indigo-200">
                @else
                    <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-lg font-semibold">
                        {{ substr(auth()->user()->nama, 0, 1) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 18.879A3 3 0 018 16h8a3 3 0 012.879 2.879M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Selamat Datang, {{ auth()->user()->nama }} ({{ auth()->user()->anggota->id_anggota }})
                    </h2>
                    <p class="text-gray-600">Ringkasan aktivitas peminjaman Anda, <span class="font-semibold">{{ now()->format('d F Y') }}</span></p>
                </div>
            </div>
            <div class="mt-4 sm:mt-0">
                <div class="flex items-center space-x-2 text-sm text-gray-600" data-clock>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Terakhir diperbarui: {{ now()->format('H:i') }} WIB</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-4 space-y-6">
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-lg hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016 2.292c1.052 0 2.062-.18 3-.512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-semibold text-gray-600">Buku Tersedia</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $bukuTersedia }}</p>
                            <p class="text-xs text-green-600">Siap dipinjam</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-semibold text-gray-600">Peminjaman Aktif</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $peminjamanAktif }}</p>
                            <p class="text-xs text-green-600">Sedang dipinjam</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-semibold text-gray-600">Buku Terlambat</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $peminjamanTerlambat }}</p>
                            <p class="text-xs text-red-600">Perlu dikembalikan</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Charts and Categories -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Tren Peminjaman Anda</h3>
                        <select id="chartPeriod" class="text-sm border border-gray-200 rounded-lg px-3 py-1 focus:outline-none focus:border-indigo-500 bg-white">
                            <option value="6">6 Bulan Terakhir</option>
                            <option value="12">12 Bulan Terakhir</option>
                        </select>
                    </div>
                    <div class="relative h-64">
                        <canvas id="peminjamanChart"></canvas>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Kategori Buku Terpopuler</h3>
                        <a href="{{ route('buku.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Cari Buku</a>
                    </div>
                    <div class="space-y-4">
                        @foreach ($kategoriPopuler as $kategori)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $kategori['color'] }}"></div>
                                    <span class="text-sm text-gray-900">{{ $kategori['nama'] }}</span>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-semibold text-gray-900">{{ $kategori['jumlah'] }}</div>
                                    <div class="text-xs text-gray-500">{{ number_format($kategori['persentase'], 1) }}%</div>
                                </div>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all duration-1000" style="background-color: {{ $kategori['color'] }}; width: {{ $kategori['persentase'] }}%"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Borrowing History -->
            <section class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">Pinjaman Anda</h3>
                        <a href="{{ route('peminjaman.riwayat') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-indigo-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Buku</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($peminjaman as $item)
                                <tr class="hover:bg-indigo-50 transition cursor-pointer">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-semibold">
                                                {{ substr($item->buku->judul, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-semibold text-gray-900">{{ $item->buku->judul }}</div>
                                                <div class="text-xs text-gray-500">{{ $item->buku->penulis }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $dueDate = \Carbon\Carbon::parse($item->tanggal_pinjam)->addDays(7);
                                            $isLate = $item->status == 'dipinjam' && now()->greaterThan($dueDate);
                                        @endphp
                                        @if ($item->status == 'dipinjam')
                                            @if ($isLate)
                                                <span class="text-red-600">Terlambat</span>
                                            @else
                                                <span class="text-yellow-600">Dipinjam</span>
                                            @endif
                                        @elseif ($item->status == 'tersedia')
                                            <span class="text-green-600">Dikembalikan</span>
                                        @else
                                            <span class="text-red-600">Hilang</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($item->status == 'dipinjam')
                                            <form action="{{ route('peminjaman.kembalikan', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-600 hover:text-green-800 hover:underline" onclick="return confirm('Kembalikan {{ $item->buku->judul }}?');">Kembalikan</button>
                                            </form>
                                        @else
                                            <span class="text-gray-400">Tidak ada aksi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-gray-200">
                    {{ $peminjaman->links('pagination::tailwind') }}
                </div>
            </section>
        </div>

        <!-- Quick Actions -->
        <div class="lg:col-span-1 space-y-6">
            <section class="bg-white rounded-xl p-6 shadow-lg">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('buku.index') }}" class="w-full bg-indigo-600 text-white py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-indigo-700 transition-transform transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016 2.292c1.052 0 2.062-.18 3-.512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                        </svg>
                        <span>Cari Buku</span>
                    </a>
                    <a href="{{ route('peminjaman.riwayat') }}" class="w-full bg-indigo-600 text-white py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-indigo-700 transition-transform transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span class="text-sm">Riwayat</span>
                    </a>
                    <a href="{{ route('denda.index') }}" class="w-full bg-indigo-500 text-white py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-indigo-600 transition-transform transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Status Denda</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="w-full bg-indigo-500 text-white py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-indigo-600 transition-transform transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Wishlist</span>
                    </a>
                    <a href="{{ route('profil.index') }}" class="w-full bg-indigo-500 text-white py-3 rounded-lg flex items-center justify-center space-x-2 hover:bg-indigo-600 transition-transform transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 18.879A3 3 0 018 16h8a3 3 0 012.879 2.879M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Profil</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Chart.js for Peminjaman Bulanan
        const ctx = document.getElementById('peminjamanChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Peminjaman Anda',
                    data: @json($chartData['data']),
                    backgroundColor: ['#4f46e5', '#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe', '#e0e7ff'],
                    borderRadius: 4
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah Peminjaman' }
                    },
                    x: {
                        title: { display: true, text: 'Bulan' }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Update chart based on period selection
        document.getElementById('chartPeriod').addEventListener('change', (e) => {
            const period = e.target.value;
            fetch(`/anggota/chart-data?period=${period}`)
                .then(response => response.json())
                .then(data => {
                    chart.data.labels = data.labels;
                    chart.data.datasets[0].data = data.data;
                    chart.update();
                });
        });

        // Update clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'Asia/Jakarta'
            });
            document.querySelector('[data-clock] span').textContent = `Terakhir diperbarui: ${timeString} WIB`;
        }
        updateClock();
        setInterval(updateClock, 60000);
    });
</script>
@endsection