<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'অ্যাডমিন লগইন' }} — ফয়সাল স্যার একাডেমি</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                <img src="{{ $siteSettings->logo_url }}" alt="{{ $siteSettings->site_name }}" class="h-11 w-auto">
            </a>
        </div>

        <div class="rounded-3xl bg-white ring-1 ring-slate-100 shadow-xl p-8 sm:p-9">
            <h1 class="text-xl font-bold text-slate-900 text-center">অ্যাডমিন লগইন</h1>
            <p class="mt-1.5 text-sm text-slate-500 text-center">শুধুমাত্র অ্যাডমিন অ্যাক্সেসের জন্য</p>

            @if (session('status'))
                <div class="mt-5 rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 px-4 py-3 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ইমেইল</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" autofocus class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">পাসওয়ার্ড</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    মনে রাখুন
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-white font-semibold bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                    লগইন করুন
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:text-violet-700">← সাইটে ফিরে যান</a>
        </p>
    </div>
</body>
</html>
