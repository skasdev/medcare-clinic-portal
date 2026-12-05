<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access — MedCare Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-sm bg-slate-900 border border-slate-800 rounded-2xl p-8 space-y-6 shadow-2xl">
        <div class="text-center space-y-1">
            <span class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">Staff Portal</span>
            <h1 class="text-2xl font-bold">Enter Admin PIN</h1>
            <p class="text-slate-400 text-xs">Demo PIN: <span class="text-slate-200 font-mono">2026</span></p>
        </div>

        @if(session('error'))
            <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-2.5 rounded-xl text-xs text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="/admin/unlock" method="POST" class="space-y-4">
            @csrf
            <input type="password" name="pin" placeholder="••••" maxlength="10" required autofocus
                class="w-full text-center tracking-[0.5em] text-xl font-bold bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500">
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 rounded-xl transition">
                Unlock Dashboard
            </button>
        </form>

        <div class="text-center">
            <a href="/" class="text-xs text-slate-400 hover:text-white transition">← Back to Booking Page</a>
        </div>
    </div>
</body>
</html>