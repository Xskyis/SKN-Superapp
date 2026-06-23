<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SKN Superapp Finance')</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/logo_skn.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink font-sans antialiased lg:flex min-h-screen">
    @php
        $financeNav = [
            ['label' => 'Dashboard', 'href' => route('finance.dashboard'), 'active' => request()->routeIs('finance.dashboard'), 'icon' => 'M3 3h7v7H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z'],
            ['label' => 'Penggajian', 'href' => route('finance.payroll.page'), 'active' => request()->routeIs('finance.payroll.page') || request()->routeIs('finance.salary-components.*'), 'icon' => 'M3 7h18v10H3zM12 10a2 2 0 1 0 0 0 4 2 2 0 0 0 0-4z'],
            ['label' => 'Tarif & Potongan', 'href' => route('finance.tariffs.page'), 'active' => request()->routeIs('finance.tariffs.page'), 'icon' => 'M19 5 5 19M7 7h.01M17 17h.01'],
            ['label' => 'Rekap Kehadiran', 'href' => route('finance.attendance-recap.page'), 'active' => request()->routeIs('finance.attendance-recap.page'), 'icon' => 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z'],
        ];
    @endphp

    <div id="sidebarOverlay" class="fixed inset-0 z-40 bg-ink/50 backdrop-blur-sm lg:hidden hidden" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-surface border-r border-hairline flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static">
        <div class="h-20 px-6 flex items-center border-b border-hairline">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-brand-600">SKN Superapp</h1>
                <p class="text-xs text-muted font-bold uppercase tracking-[0.22em] mt-1">Finance Management</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
            @foreach ($financeNav as $item)
                <a href="{{ $item['href'] }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ $item['active'] ? 'bg-brand-50 text-brand-600 font-extrabold border-l-4 border-brand-600' : 'text-muted hover:bg-canvas hover:text-ink font-semibold border-l-4 border-transparent' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>


    </aside>

    <main class="min-h-screen flex-1 lg:h-screen lg:overflow-hidden lg:flex lg:flex-col">
        <header class="h-16 lg:h-20 bg-surface border-b border-hairline flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-3 flex-1">
                <button onclick="toggleSidebar()" class="p-2 -ml-2 text-muted hover:text-ink lg:hidden rounded-lg hover:bg-canvas transition-colors" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <form method="GET" action="{{ url()->current() }}" class="hidden sm:block w-full max-w-md relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari data finansial..." class="w-full bg-canvas border border-transparent rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-brand-600 focus:bg-surface outline-none transition text-ink placeholder-muted">
                    @if(request('period'))
                        <input type="hidden" name="period" value="{{ request('period') }}">
                    @endif
                </form>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative group" id="notificationDropdownContainer">
                    <button id="notificationBtn" class="hidden md:inline-flex items-center justify-center w-10 h-10 rounded-xl text-muted hover:text-ink hover:bg-canvas transition focus:outline-none relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        <span id="notificationBadge" class="absolute top-2 right-2 w-2 h-2 bg-danger rounded-full border border-surface hidden"></span>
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
                <div class="h-8 w-px bg-hairline hidden md:block"></div>
                <div class="text-right hidden sm:block">
                    <div class="font-extrabold text-sm leading-tight text-ink">{{ auth()->user()->name ?? 'Admin Keuangan' }}</div>
                    <div class="text-xs text-brand-600 font-semibold">Keuangan</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 border border-hairline flex items-center justify-center font-black">
                    {{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 1)) }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="p-2 text-muted hover:text-danger rounded-xl hover:bg-canvas transition-colors" title="Keluar" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    </button>
                </form>
            </div>
        </header>

        <div class="p-4 lg:p-8 lg:flex-1 lg:overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.toggle('hidden');
        }

        document.querySelectorAll('[data-generate-payroll]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const button = form.querySelector('button');
                const oldText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = 'Memproses...';

                try {
                    const data = Object.fromEntries(new FormData(form).entries());
                    await window.axios.post(form.action, data);
                    window.location.reload();
                } catch (error) {
                    alert(error.response?.data?.message || 'Payroll gagal digenerate.');
                    button.disabled = false;
                    button.innerHTML = oldText;
                }
            });
        });
    </script>
</body>
</html>
