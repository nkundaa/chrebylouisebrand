<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Chrebylouise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#0a0a0a] text-white min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold font-display text-white">Chrebylouise</h1>
            <p class="text-sm text-gray-400 mt-1">Admin Panel</p>
        </div>

        <form method="POST" action="{{ route('admin.auth') }}" class="bg-[#1a1a1a] p-6 border border-gray-800">
            @csrf

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-900/30 text-red-400 text-xs font-medium border border-red-900/50">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <div class="mb-4">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Username</label>
                <input type="text" name="username" required autofocus
                       class="w-full bg-[#0a0a0a] border border-gray-700 px-4 py-3 text-sm text-white focus:outline-none focus:border-white transition-colors"
                       placeholder="admin">
            </div>

            <div class="mb-6">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-[#0a0a0a] border border-gray-700 px-4 py-3 text-sm text-white focus:outline-none focus:border-white transition-colors"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn-primary w-full py-3 text-sm">Sign In</button>
        </form>

        <p class="text-xs text-gray-400 text-center mt-4">
            <a href="{{ route('home') }}" class="hover:underline">← Back to store</a>
        </p>
    </div>
</body>
</html>
