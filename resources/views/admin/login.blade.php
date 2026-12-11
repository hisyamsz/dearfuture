<!DOCTYPE html>
<html lang="en" class="df-admin-world">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign-in | DearFuture</title>
    <style>html,body{background-color:#F5F5F0;background-image:none;}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="df-admin-world bg-[#F5F5F0] text-[#0B192F] min-h-screen flex items-center justify-center p-6">
    <main class="w-full max-w-md rounded-lg bg-white border border-[#E2E2DA] p-8 sm:p-10">
        <div class="flex items-center gap-3 pb-6 border-b border-[#E2E2DA]">
            <span class="w-9 h-9 rounded-full bg-[#0B192F] flex items-center justify-center text-xs font-mono text-[#C7B27B]">DF</span>
            <div>
                <h1 class="font-serif text-2xl text-[#0B192F] leading-none">DearFuture Admin</h1>
                <p class="mt-1 text-xs text-[#6E6E66]">Content-blind operations sign-in</p>
            </div>
        </div>

        @if ($errors->any())
            <x-ui.alert variant="error" class="mt-6">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <form method="POST" action="{{ route('admin.authenticate') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm text-[#142238] mb-1.5">Admin email</label>
                <x-ui.input
                    id="email"
                    name="email"
                    type="email"
                    surface="admin"
                    required
                    :value="old('email')"
                    placeholder="ops@dearfuture.internal"
                />
            </div>

            <div>
                <label for="password" class="block text-sm text-[#142238] mb-1.5">Password</label>
                <x-ui.input
                    id="password"
                    name="password"
                    type="password"
                    surface="admin"
                    required
                    placeholder="Enter admin password"
                />
            </div>

            <x-ui.button type="submit" variant="admin" size="md" class="w-full">
                Sign in to operations console
            </x-ui.button>
        </form>

        <p class="mt-6 pt-5 border-t border-[#E2E2DA] text-xs text-[#767676] leading-relaxed">
            Create admin accounts with <code class="font-mono text-[#142238]">php artisan dearfuture:create-admin</code>. Public registration is disabled.
        </p>
    </main>
</body>
</html>
