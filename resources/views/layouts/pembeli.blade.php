<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pembeli')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col">

    {{-- Header --}}
    <header class="bg-gray-800 shadow-md">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('pembeli.index') }}" class="text-2xl font-bold text-yellow-400">JokiStore</a>
            <nav>
                <ul class="flex gap-6 items-center">
                    <li>
                        <a href="{{ route('pembeli.index') }}" class="hover:text-yellow-400 transition">Beranda</a>
                    </li>
                    <li>
                        <a href="/orders" class="hover:text-yellow-400 transition">Pesanan</a>
                    </li>
                    {{-- Tambahkan menu lain jika perlu --}}
                </ul>
            </nav>
        </div>
    </header>

    {{-- Main content --}}
    <main class="flex-1 max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-800 mt-auto">
        <div class="max-w-6xl mx-auto px-6 py-4 text-gray-400 text-sm text-center">
            &copy; {{ date('Y') }} JokiStore. All rights reserved.
        </div>
    </footer>

</body>
</html>
