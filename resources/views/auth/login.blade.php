<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ITFest POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body, button, input { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="flex h-screen items-center justify-center bg-slate-50 selection:bg-itfest selection:text-white">
    <div class="w-full max-w-md rounded-[32px] border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
        <div class="mb-7 flex flex-col items-center justify-center text-center">
            <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-50 p-2 ring-1 ring-slate-100">
                <img src="{{ asset('images/LogoITF.png') }}" alt="ITFest Logo" class="h-10 w-10 object-contain">
            </div>
            <h1 class="text-3xl font-black tracking-tight text-slate-800">ITFest POS</h1>
            <p class="mt-1 text-[10px] font-extrabold uppercase tracking-[0.3em] text-slate-400">Point of Sales System</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-center text-sm font-semibold text-rose-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5 text-left">
            @csrf

            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition-all placeholder:text-slate-400 focus:border-itfest focus:bg-white focus:outline-none focus:ring-2 focus:ring-itfest/20"
                    placeholder="kasir@itfest.com">
            </div>

            <div>
                <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 transition-all placeholder:text-slate-400 focus:border-itfest focus:bg-white focus:outline-none focus:ring-2 focus:ring-itfest/20"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-sm text-slate-600">
                <label class="flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-itfest focus:ring-itfest">
                    <span class="text-xs font-medium">Remember Me</span>
                </label>
            </div>

            <button type="submit"
                class="w-full rounded-2xl bg-itfest py-3.5 text-xs font-extrabold uppercase tracking-[0.22em] text-white shadow-md shadow-itfest/20 transition-all hover:bg-opacity-90">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>