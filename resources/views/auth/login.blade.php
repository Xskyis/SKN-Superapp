<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - SKN Superapp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink font-sans flex items-center justify-center p-6">
    <form method="POST" action="{{ route('login.store') }}" class="w-full max-w-sm bg-surface border border-hairline rounded-2xl p-6 space-y-5 shadow-sm">
        @csrf
        <div>
            <h1 class="text-2xl font-bold text-ink">SKN Superapp</h1>
            <p class="text-sm text-muted mt-1">Masuk sesuai role demo.</p>
        </div>

        @if ($errors->any())
            <div class="text-sm text-danger bg-red-50 border border-red-100 rounded-xl p-3">
                {{ $errors->first() }}
            </div>
        @endif

        <label class="block space-y-1.5">
            <span class="text-xs font-medium text-muted">Email</span>
            <input name="email" type="email" value="{{ old('email', 'hrd@demo.com') }}" required class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500">
        </label>

        <label class="block space-y-1.5">
            <span class="text-xs font-medium text-muted">Password</span>
            <input name="password" type="password" value="password" required class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500">
        </label>

        <button class="w-full bg-brand-600 text-white py-3 rounded-xl font-semibold hover:bg-brand-700 transition-colors">Login</button>

        <div class="text-xs text-muted space-y-1">
            <p>Demo: pegawai@demo.com / password</p>
            <p>Demo: hrd@demo.com / password</p>
            <p>Demo: keuangan@demo.com / password</p>
        </div>
    </form>
</body>
</html>
