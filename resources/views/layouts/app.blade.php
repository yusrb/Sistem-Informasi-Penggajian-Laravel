<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - @yield('judul')</title>

     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .nav-gradient {
            background: linear-gradient(90deg, #1e3a8a, #3b82f6);
        }
        .hover-scale {
            transition: transform 0.2s ease-in-out;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .shadow-glow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class=" antialiased">
    @include('layouts.navbar')
    <main class="container mx-auto px-6 py-8 max-w-7xl">
        @if (session('sukses'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 shadow-lg transition-all duration-300">
                {{ session('sukses') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 shadow-lg transition-all duration-300">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 shadow-lg transition-all duration-300">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $kesalahan)
                        <li>{{ $kesalahan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('konten')
    </main>

        <script>
    document.addEventListener('DOMContentLoaded', () => {
        const userMenuButton = document.getElementById('userMenuButton');
        const userDropdown = document.getElementById('userDropdown');

        if(userMenuButton && userDropdown){
            userMenuButton.addEventListener('click', () => {
                userDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }
    });

    document.addEventListener('visibilitychange', () => {
        const userDropdown = document.getElementById('userDropdown');
        if (!document.hidden && userDropdown) {
            userDropdown.classList.add('hidden');
        }
    });
    </script>
    @yield('scripts')
</body>
</html>