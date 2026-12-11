<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign-in — DearFuture</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F5F0] text-[#0B192F] min-h-screen flex items-center justify-center p-6" style="background-image:none;">
    <main class="w-full max-w-md rounded-xl bg-white border border-[#DFDFD7] p-8 sm:p-10 shadow-[0_12px_32px_rgba(11,25,47,0.06)]">
        <div class="flex items-center gap-3 pb-6 border-b border-[#EAEAE2]">
            <img src="/assets/plates/brand-emblem.png" alt="DearFuture crest" class="w-10 h-10 object-contain">
            <div>
                <h1 class="font-serif text-2xl text-[#0B192F] leading-none">DearFuture Admin</h1>
                <p class="mt-1 text-xs text-[#6E6E66]">Content-blind operations sign-in</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.authenticate') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm text-[#142238] mb-1.5">Admin email</label>
                <input id="email" name="email" type="email" required value="ops@dearfuture.internal" class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-[#0B192F] text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm text-[#142238] mb-1.5">Password</label>
                <input id="password" name="password" type="password" required value="demo-password" class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F4] border border-[#C9C9BE] text-[#0B192F] text-sm">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-md bg-[#0B192F] text-white text-sm hover:bg-[#172C4D] transition-colors cursor-pointer">
                Sign in to operations console
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-[#EAEAE2] text-xs text-[#767676] leading-relaxed">
            Admin accounts are provisioned strictly via <code class="font-mono text-[#142238]">php artisan dearfuture:create-admin</code>. Public registration is disabled.
        </p>
    </main>
</body>
</html>
