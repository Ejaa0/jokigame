<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Joki Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 p-5 space-y-4">
        <h2 class="text-xl font-bold mb-6">Admin Panel</h2>
        <nav class="flex flex-col gap-3">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-400">🏠 Dashboard</a>
            <a href="{{ route('games.index') }}" class="hover:text-blue-400">🎮 Games</a>
            

            
        </nav>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</body>
</html>
