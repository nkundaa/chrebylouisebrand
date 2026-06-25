<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <title>@yield('title', 'Dashboard') — Admin / Chrebylouise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#0a0a0a] text-white antialiased">
    <nav class="bg-[#1a1a1a] border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-14">
            <a href="{{ route('admin.dashboard') }}" class="font-display font-bold text-base text-white">Chrebylouise Admin</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('admin.products') }}" class="text-gray-400 hover:text-white transition-colors">Products</a>
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-white transition-colors" target="_blank">Store</a>
                <a href="{{ route('admin.logout') }}" class="text-gray-500 hover:text-red-400 transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        @if(session('success'))
            <div class="mb-6 p-3 bg-[#1a1a1a] text-green-400 text-xs font-medium border border-gray-700">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
