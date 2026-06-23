<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - SKN Superapp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/webp" href="{{ asset('assets/logo_skn.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-4px); }
            20%, 40%, 60%, 80% { transform: translateX(4px); }
        }
        .animate-shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
    </style>
</head>
<body class="min-h-screen bg-canvas text-ink font-sans flex antialiased">
    
    <!-- Left Side: Branding / Visual (Hidden on mobile) -->
    <div class="hidden lg:flex w-1/2 bg-ink relative overflow-hidden items-center justify-center">
        <!-- Decorative blurred circles -->
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-brand-600 rounded-full mix-blend-screen filter blur-[80px] opacity-60 animate-blob pointer-events-none"></div>
        <div class="absolute top-[20%] right-[-10%] w-[50%] h-[50%] bg-brand-700 rounded-full mix-blend-screen filter blur-[80px] opacity-60 animate-blob animation-delay-2000 pointer-events-none"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-[50%] h-[50%] bg-emerald-500 rounded-full mix-blend-screen filter blur-[80px] opacity-30 animate-blob animation-delay-4000 pointer-events-none"></div>

        <!-- Content -->
        <div class="relative z-10 flex flex-col items-start justify-center h-full max-w-lg px-8 lg:px-16 animate-fade-in-up w-full">
            <img src="{{ asset('assets/logo_skn.webp') }}" alt="SKN Superapp Logo" class="h-52 w-auto drop-shadow-xl object-contain object-left -translate-x-24 translate-y-14">
            <h1 class="text-5xl font-bold text-white mb-6 leading-[1.15] tracking-tight">SKN Super APP<br>Portal HRIS<br></h1>
            <p class="text-xl text-surface/80 leading-relaxed mb-10">Tingkatkan efisiensi kerja dan kelola sumber daya perusahaan dengan lebih cerdas menggunakan SKN Superapp.</p>
            
            <div class="flex items-center gap-5 text-white/80 text-sm font-medium w-full">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-400"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    Secure
                </div>
                <div class="w-1.5 h-1.5 bg-brand-600 rounded-full"></div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-400"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    Fast
                </div>
                <div class="w-1.5 h-1.5 bg-brand-600 rounded-full"></div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-400"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    Reliable
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-surface relative">
        <div class="w-full max-w-md animate-fade-in-up relative z-10">
            <!-- Mobile Logo -->
            <div class="lg:hidden flex items-center gap-4 mb-10">
                <img src="{{ asset('assets/logo_skn.webp') }}" alt="SKN Superapp Logo" class="w-24 h-auto drop-shadow-md shrink-0 object-contain">
                <span class="text-3xl font-bold text-ink">SKN Superapp</span>
            </div>

            <div class="mb-10">
                <h2 class="text-3xl font-bold text-ink mb-2 tracking-tight">Selamat Datang Kembali</h2>
                <p class="text-muted">Masukkan email dan password Anda untuk mengakses dashboard.</p>
            </div>

            @if ($errors->any())
                <div class="mb-8 p-4 rounded-xl bg-red-50 border border-red-100 flex gap-3 text-danger animate-shake items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                    <div class="text-sm font-semibold leading-relaxed">{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Alamat Email</label>
                    <div class="relative group">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-muted group-focus-within:text-brand-600 transition-colors pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </div>
                        <input name="email" type="email" value="{{ old('email', 'hrd@demo.com') }}" required placeholder="email@perusahaan.com" class="w-full bg-canvas border border-hairline rounded-xl py-3.5 pl-12 pr-4 text-sm font-medium focus:ring-2 focus:ring-brand-500 focus:bg-surface outline-none text-ink transition-all placeholder-muted/60">
                    </div>
                </div>

                <!-- Show/Hide Password -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Password</label>
                    </div>
                    <div class="relative group">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-muted group-focus-within:text-brand-600 transition-colors pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        
                        <input id="password" name="password" type="password" value="password" required placeholder="••••••••" class="w-full bg-canvas border border-hairline rounded-xl py-3.5 pl-12 pr-12 text-sm font-medium focus:ring-2 focus:ring-brand-500 focus:bg-surface outline-none text-ink transition-all placeholder-muted/60">
                        
                        <!-- Toggle Button -->
                        <button type="button" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.querySelector('.eye-off').style.display = p.type === 'password' ? 'block' : 'none'; this.querySelector('.eye-on').style.display = p.type === 'password' ? 'none' : 'block';" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted hover:text-brand-600 transition-colors focus:outline-none">
                            <svg class="eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-on" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-1">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative flex items-center">
                            <input type="checkbox" name="remember" class="peer sr-only">
                            <div class="w-5 h-5 rounded border border-hairline bg-canvas peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-colors shadow-sm"></div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <span class="text-sm font-semibold text-ink group-hover:text-brand-600 transition-colors">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-brand-600 text-white py-3.5 rounded-xl font-bold hover:bg-brand-700 transition-all shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 mt-6 flex items-center justify-center gap-2 group transform hover:-translate-y-0.5 border border-brand-500/50">
                    Masuk ke Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </form>

            <div class="mt-10 border-t border-hairline pt-8">
                <p class="text-[10px] font-bold text-muted uppercase tracking-widest mb-4">Akses Cepat Mode Demo</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" onclick="document.querySelector('input[name=email]').value='pegawai@demo.com'; document.querySelector('input[name=password]').value='password';" class="text-left p-3.5 rounded-xl border border-hairline bg-canvas hover:border-brand-400 hover:bg-surface hover:shadow-sm transition-all group">
                        <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Akses Pegawai</div>
                        <div class="text-xs text-muted mt-1">pegawai@demo.com</div>
                    </button>
                    <button type="button" onclick="document.querySelector('input[name=email]').value='hrd@demo.com'; document.querySelector('input[name=password]').value='password';" class="text-left p-3.5 rounded-xl border border-hairline bg-canvas hover:border-brand-400 hover:bg-surface hover:shadow-sm transition-all group">
                        <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Akses HRD</div>
                        <div class="text-xs text-muted mt-1">hrd@demo.com</div>
                    </button>
                    <button type="button" onclick="document.querySelector('input[name=email]').value='keuangan@demo.com'; document.querySelector('input[name=password]').value='password';" class="text-left p-3.5 rounded-xl border border-hairline bg-canvas hover:border-brand-400 hover:bg-surface hover:shadow-sm transition-all group sm:col-span-2">
                        <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Akses Keuangan</div>
                        <div class="text-xs text-muted mt-1">keuangan@demo.com</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
