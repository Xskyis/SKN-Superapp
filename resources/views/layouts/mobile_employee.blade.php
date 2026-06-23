<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SKN Superapp - Portal Pegawai">
    <title>@yield('title', 'Portal Pegawai - SKN Superapp')</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/logo_skn.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Dynamic Island Navbar */
        .dynamic-island-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: calc(100% - 32px);
            max-width: 480px;
            margin-bottom: max(16px, env(safe-area-inset-bottom, 16px));
            pointer-events: none;
        }

        .nav-pill {
            background: rgba(15, 42, 84, 0.82);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 2px 40px rgba(15, 42, 84, 0.45),
                0 1px 0 rgba(255,255,255,0.10) inset,
                0 0 0 0.5px rgba(255,255,255,0.08);
            border-radius: 32px;
            padding: 10px 16px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: auto;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 8px 14px;
            border-radius: 22px;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            color: rgba(255,255,255,0.45);
            cursor: pointer;
            text-decoration: none;
            position: relative;
            min-width: 64px;
            z-index: 2;
            pointer-events: auto;
        }

        .nav-item.active {
            color: #ffffff;
        }

        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            background: #1E50F0;
            border-radius: 50%;
            box-shadow: 0 0 6px #1E50F0;
        }

        .nav-item-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        /* Center Absen Button Wrapper */
        .absen-btn-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            transform: translateY(-10px);
            text-decoration: none;
            flex-shrink: 0;
            z-index: 3;
            pointer-events: auto;
        }

        .absen-btn-wrapper:hover .absen-btn,
        .absen-btn-wrapper:active .absen-btn {
            transform: translateY(-4px) scale(1.06);
            box-shadow:
                0 8px 28px rgba(30, 80, 240, 0.7),
                0 0 0 4px rgba(30, 80, 240, 0.25);
        }

        .absen-label {
            font-size: 10px;
            font-weight: 800;
            color: rgba(255,255,255,0.75);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        /* Center Absen Button */
        .absen-btn {
            position: relative;
            width: 58px;
            height: 58px;
            background: linear-gradient(145deg, #1E50F0, #0F2A54);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 4px 20px rgba(30, 80, 240, 0.55),
                0 0 0 3px rgba(30, 80, 240, 0.20),
                0 1px 0 rgba(255,255,255,0.25) inset;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            flex-shrink: 0;
        }

        .absen-btn:active {
            transform: scale(0.94);
        }

        .absen-btn-glow {
            position: absolute;
            inset: -4px;
            border-radius: 24px;
            background: radial-gradient(ellipse at center, rgba(30, 80, 240, 0.4), transparent 70%);
            animation: pulse-glow 2.5s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes pulse-glow {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.08); }
        }

        /* Mobile content padding */
        .mobile-content {
            padding-bottom: calc(100px + env(safe-area-inset-bottom, 0px));
        }

        /* Hero gradient */
        .hero-gradient {
            background: linear-gradient(145deg, #0F2A54 0%, #1E3A7A 50%, #1E50F0 100%);
        }

        /* Glassmorphism card for mobile */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.8);
        }

        /* Smooth page transitions */
        .page-enter {
            animation: slideUp 0.3s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Haptic ring on absen press */
        .absen-ring {
            position: absolute;
            inset: -8px;
            border-radius: 28px;
            border: 2px solid rgba(30, 80, 240, 0.4);
            animation: ring-expand 2s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes ring-expand {
            0% { transform: scale(0.9); opacity: 0.8; }
            100% { transform: scale(1.2); opacity: 0; }
        }
    </style>
</head>
<body class="bg-canvas min-h-full font-sans antialiased">

    <!-- Mobile Header -->
    <header class="sticky top-0 z-50 bg-surface/90 backdrop-blur-xl border-b border-hairline/50 px-4 py-3 flex items-center justify-between" style="padding-top: max(12px, env(safe-area-inset-top, 12px))">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-brand-600 rounded-xl flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-black text-brand-600 leading-tight tracking-wide">SKN</div>
                <div class="text-[9px] text-muted font-bold uppercase tracking-widest leading-none">Superapp</div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <!-- Notification Bell -->
            <div class="relative group" id="notificationDropdownContainer">
                <button id="notificationBtn" class="relative w-9 h-9 rounded-full bg-canvas flex items-center justify-center text-muted hover:text-ink transition-colors focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span id="notificationBadge" class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger rounded-full border-2 border-surface hidden"></span>
                </button>
                <div id="notificationMenu" class="fixed top-[72px] right-4 left-4 sm:absolute sm:top-auto sm:right-0 sm:left-auto sm:w-80 sm:mt-3 bg-surface border border-hairline rounded-xl shadow-2xl opacity-0 invisible transition-all duration-200 transform scale-95 sm:origin-top-right origin-top z-50">
                    <div class="p-3 border-b border-hairline flex justify-between items-center bg-canvas rounded-t-xl">
                        <h3 class="font-bold text-ink">Notifikasi</h3>
                        <button id="markAllReadBtn" class="text-xs text-brand-600 hover:text-brand-700 font-medium hidden">Tandai semua dibaca</button>
                    </div>
                    <div id="notificationList" class="max-h-[60vh] overflow-y-auto">
                        <div class="p-4 text-center text-sm text-muted">Memuat...</div>
                    </div>
                </div>
            </div>
            <!-- Logout Button -->
            <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="w-9 h-9 rounded-full bg-canvas flex items-center justify-center text-muted hover:text-danger transition-colors" title="Keluar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
            </button>
            <!-- Avatar -->
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'Pegawai') }}&background=1E50F0&color=fff&rounded=true" alt="{{ auth()->user()?->name ?? 'Pegawai' }}" class="w-9 h-9 rounded-full border-2 border-brand-100 object-cover">
        </div>
    </header>

    <!-- Page Content -->
    <main class="mobile-content page-enter">
        @yield('content')
    </main>

    <!-- Dynamic Island Bottom Navbar -->
    <div class="dynamic-island-nav">
        <div class="nav-pill">
            <!-- Beranda -->
            <a href="{{ route('pegawai.dashboard') }}" class="nav-item {{ request()->is('pegawai/dashboard') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="{{ request()->is('pegawai/dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span class="nav-item-label">Beranda</span>
            </a>

            <!-- Center Absen Button -->
            <a href="{{ route('pegawai.absen') }}" class="absen-btn-wrapper">
                <div class="absen-btn">
                    <div class="absen-btn-glow"></div>
                    <div class="absen-ring"></div>
                    <!-- Fingerprint / Scan icon for attendance -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12C2 6.5 6.5 2 12 2a10 10 0 0 1 8 4"/>
                        <path d="M5 19.5C5.5 18 6 15 6 12c0-1.7.7-3.3 1.8-4.5"/>
                        <path d="M10 21.5c.1-1.2.3-2.4.3-3.5 0-3.5 1.7-4.5 3.7-4.5 2.1 0 3.7 1 3.7 4.5 0 .4 0 .8-.1 1.2"/>
                        <path d="M22 19c-.5 1-1.5 2-2.5 2.5"/>
                        <path d="M2 22c1-1.5 2-3 2-5"/>
                        <path d="M14 21.5c0-2.5.4-4 2.5-4s2.5 2 2.5 4"/>
                        <path d="M12 8a4 4 0 0 1 4 4"/>
                        <path d="M8.5 8A7.5 7.5 0 0 1 12 6.5"/>
                    </svg>
                </div>
                <span class="absen-label">Absen</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('pegawai.profile') }}" class="nav-item {{ request()->is('pegawai/profile') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="{{ request()->is('pegawai/profile') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                <span class="nav-item-label">Profil</span>
            </a>
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

</body>
</html>
