<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DearFuture | Private letters across time</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <meta name="description"
        content="Write a private letter to your future self or someone you love. No account needed. Your letter stays sealed until delivery day, then opens on paper you choose.">
    <style>
        html,
        body {
            background-color: #F4F3EE;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="homeShowcase(@js(['initialTheme' => 'classic-ivory', 'themes' => $themes]))" class="min-h-screen overflow-x-clip">
    <div class="df-app-shell">
        <x-layout.archival-rail />

        <div class="min-w-0 flex-1 flex flex-col">
            <x-home.hero-stage />

            <main class="relative flex-1 px-6 sm:px-10 lg:px-16 overflow-hidden">
                <img src="/assets/plates/suminagashi-ink.png" alt="" aria-hidden="true"
                    class="no-print pointer-events-none select-none hidden lg:block absolute bottom-24 -right-24 w-[32rem] h-[22rem] object-cover opacity-22"
                    style="mask-image:radial-gradient(ellipse 75% 75% at 75% 50%, black 25%, transparent 90%); -webkit-mask-image:radial-gradient(ellipse 75% 75% at 75% 50%, black 25%, transparent 90%);">

                <x-home.sample-showcase :themes="$themes" :sample-letter="$sampleLetter" />
                <x-home.journey-section />
                <x-home.closing-section />
            </main>

            <x-layout.public-footer />
        </div>
    </div>
</body>

</html>
