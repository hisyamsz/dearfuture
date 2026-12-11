<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DearFuture | Private letters across time')</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <style>
        html,
        body {
            background-color: #F4F3EE;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ mobileMenu: false }" class="min-h-screen overflow-x-clip">
    <div class="df-app-shell">
        <x-layout.archival-rail />
        <x-layout.mobile-header />

        <div class="relative min-w-0 flex-1 flex flex-col">
            <img src="/assets/plates/suminagashi-ink.png" alt="" aria-hidden="true"
                class="no-print pointer-events-none select-none absolute top-0 right-0 w-[34rem] max-w-[65vw] h-64 object-cover opacity-55"
                style="mask-image:radial-gradient(ellipse 80% 85% at 88% 18%, black 30%, transparent 94%); -webkit-mask-image:radial-gradient(ellipse 80% 85% at 88% 18%, black 30%, transparent 94%);">

            <main class="relative z-10 flex-1 px-5 sm:px-10 lg:px-14 py-10 sm:py-14">
                @yield('content')
            </main>

            <x-layout.public-footer />
        </div>
    </div>
</body>

</html>
