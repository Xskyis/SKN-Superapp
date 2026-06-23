<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SKN Superapp')</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/logo_skn.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink font-sans antialiased flex h-screen overflow-hidden">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 z-40 bg-ink/50 backdrop-blur-sm lg:hidden hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-hairline flex flex-col h-full flex-shrink-0 transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-hairline">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/logo_skn.webp') }}" alt="SKN Logo" class="h-12 w-auto object-contain drop-shadow-sm">
                <div>
                    <h1 class="font-bold text-brand-600 leading-tight">SKN Superapp</h1>
                    <p class="text-xs text-muted font-medium">Enterprise HRIS</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="/hrd/dashboard" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/dashboard') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                Dashboard
            </a>
            <a href="/hrd/pegawai" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/pegawai') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Pegawai
            </a>
            <a href="/hrd/departemen" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/departemen') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="18" x="3" y="3" rx="1"/><rect width="8" height="12" x="13" y="9" rx="1"/></svg>
                Departemen
            </a>
            <a href="/hrd/kelas-jabatan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/kelas-jabatan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>
                Kelas Jabatan
            </a>
            <a href="/hrd/absensi" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/absensi') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                Absensi
            </a>
            <a href="/hrd/verifikasi-pengajuan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/verifikasi-pengajuan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                Verifikasi Pengajuan
            </a>
            <a href="/hrd/penugasan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/penugasan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
                Penugasan
            </a>
            <a href="/hrd/pengumuman" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/pengumuman') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
                Pengumuman
            </a>
            <a href="/hrd/pengaturan#lokasi" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('hrd/pengaturan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                Lokasi & Geofence
            </a>
        </nav>

        <!-- Sidebar Footer Action -->
        <div class="p-4 border-t border-hairline">
            <a href="{{ route('hrd.announcements.page') }}" class="w-full bg-ink text-white py-3 px-4 rounded-xl flex items-center justify-center gap-2 font-medium hover:bg-opacity-90 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                Buat Pengumuman
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Topbar -->
        <header class="h-16 md:h-20 bg-surface border-b border-hairline flex items-center justify-between px-4 md:px-8 flex-shrink-0">
            <div class="flex items-center gap-3 flex-1 md:flex-none">
                <button onclick="toggleSidebar()" class="p-2 -ml-2 text-muted hover:text-ink lg:hidden rounded-lg hover:bg-canvas transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                </button>
                <form method="GET" action="{{ url()->current() }}" class="hidden md:block w-96 relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data, pegawai..." class="w-full bg-canvas border-none rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink placeholder-muted">
                </form>
            </div>

            <div class="flex items-center gap-4 md:gap-6 shrink-0">
                <div class="flex items-center gap-4">
                    <div class="relative group" id="notificationDropdownContainer">
                        <button id="notificationBtn" class="text-muted hover:text-ink relative transition-colors focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                            <span id="notificationBadge" class="absolute top-0 right-0 w-2 h-2 bg-danger rounded-full border border-surface hidden"></span>
                        </button>
                        <div id="notificationMenu" class="absolute right-0 mt-2 w-80 bg-surface border border-hairline rounded-xl shadow-lg opacity-0 invisible transition-all duration-200 transform scale-95 origin-top-right z-50">
                            <div class="p-3 border-b border-hairline flex justify-between items-center bg-canvas rounded-t-xl">
                                <h3 class="font-bold text-ink">Notifikasi</h3>
                                <button id="markAllReadBtn" class="text-xs text-brand-600 hover:text-brand-700 font-medium hidden">Tandai semua dibaca</button>
                            </div>
                            <div id="notificationList" class="max-h-96 overflow-y-auto">
                                <div class="p-4 text-center text-sm text-muted">Memuat...</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="h-8 w-px bg-hairline"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="font-semibold text-sm leading-tight text-ink">{{ auth()->user()?->name ?? 'User' }}</div>
                        <div class="text-xs text-muted">{{ auth()->user()?->roles?->pluck('name')->map(fn ($role) => ucfirst($role))->implode(', ') ?: 'User' }}</div>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'User') }}&background=0D8ABC&color=fff&rounded=true" alt="{{ auth()->user()?->name ?? 'User' }}" class="w-10 h-10 rounded-full border border-hairline">
                    
                    <div class="h-8 w-px bg-hairline"></div>
                    
                    <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-muted hover:text-danger p-2 rounded-xl hover:bg-canvas transition-colors" title="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-100 bg-green-50 px-4 py-3 text-sm font-semibold text-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-semibold text-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
