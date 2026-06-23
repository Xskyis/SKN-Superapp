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
            <a href="/employee/dashboard" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/dashboard') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                Dashboard
            </a>
            <a href="/employee/absensi" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/absensi') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                Absensi
            </a>
            <a href="/employee/pengajuan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/pengajuan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                Pengajuan
            </a>
            <a href="/employee/slip-gaji" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/slip-gaji') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                Slip Gaji
            </a>
            <a href="/employee/penugasan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/penugasan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
                Penugasan
            </a>
            <a href="/employee/pengumuman" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/pengumuman') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
                Pengumuman
            </a>
            <a href="/employee/pengaturan" class="flex items-center gap-3 px-3 py-2.5 {{ request()->is('employee/pengaturan') ? 'bg-brand-50 text-brand-600 font-bold' : 'text-muted hover:bg-canvas font-medium' }} rounded-xl transition-colors mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                Settings
            </a>
        </nav>

        <!-- Sidebar Footer Action -->
        <div class="p-4">
            <button class="w-full bg-[#0F2A54] text-white py-3 px-4 rounded-xl flex items-center justify-center gap-2 font-bold hover:bg-[#0F2A54]/90 transition-opacity shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Quick Clock-In
            </button>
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
                <div class="hidden md:block">
                    <h2 class="text-xl font-bold text-ink mb-0.5">Halo Budi Santoso</h2>
                    <p class="text-[10px] text-muted font-bold tracking-widest uppercase">Senior HR Specialist • Pegawai</p>
                </div>
            </div>

            <div class="flex items-center gap-4 md:gap-6 shrink-0">
                <div class="flex items-center gap-4">
                    <button class="text-muted hover:text-ink transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                    </button>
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
                    <img src="https://i.pravatar.cc/150?u=budi" alt="Budi Santoso" class="w-10 h-10 rounded-full border border-hairline object-cover">
                    
                    <div class="h-8 w-px bg-hairline"></div>
                    
                    <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-muted hover:text-danger p-2 rounded-xl hover:bg-canvas transition-colors" title="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8">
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
