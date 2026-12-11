<!DOCTYPE html>
<html lang="en" class="df-admin-world">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DearFuture Operations')</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <style>html,body{background-color:#F5F5F0;background-image:none;}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="df-admin-world bg-[#F5F5F0] text-[#0B192F] min-h-screen">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[240px_1fr]">
        <x-layout.admin-sidebar />

        <main class="min-w-0 px-6 sm:px-10 py-8">
            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
