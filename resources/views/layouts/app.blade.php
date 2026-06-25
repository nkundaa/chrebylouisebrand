<!DOCTYPE html>
<html lang="en" class="dark overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="description" content="Chrebylouise is a modern Rwandan fashion and streetwear brand offering stylish T-shirts, pants, and necklaces. Shop premium clothing in Kigali and pay easily with MTN Mobile Money.">
    <meta name="keywords" content="clothing brand Rwanda, streetwear Kigali, buy T-shirts Rwanda, fashion brand Rwanda, pants Rwanda fashion, necklaces Rwanda shop, Chrebylouise brand">
    <meta name="author" content="Chrebylouise">
    <meta property="og:title" content="Chrebylouise — Wear Confidence. Define Your Style.">
    <meta property="og:description" content="Modern Rwandan streetwear brand offering stylish T-shirts, pants, and necklaces. Premium urban fashion for the confident generation.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <title>Chrebylouise — @yield('title', 'Wear Confidence. Define Your Style.')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 130'><text x='300' y='100' text-anchor='middle' font-family='Dancing+Script,Great+Vibes,Brush+Script+MT,cursive' font-size='80' font-weight='700' fill='%23111'>Chrebylouise</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#0a0a0a] text-[#f5f5f5] antialiased overflow-x-hidden transition-colors duration-300">

    @include('partials.navbar')
    @include('partials.toast')

    <main class="pt-14 md:pt-20">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
