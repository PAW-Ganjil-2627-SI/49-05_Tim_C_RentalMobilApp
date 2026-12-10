<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Rental Car Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            950: '#072417',
                            900: '#0B3622',
                            800: '#115E3B',
                            700: '#157347',
                            600: '#1A8A56',
                            500: '#22A466',
                            100: '#E7F3EC',
                            50:  '#F3F9F5',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #E7ECEA;
            color: #111827;
        }

        /* Donezo diagonal stripe pattern for inactive analytics bars & gauge remainder */
        .bg-striped {
            background-image: repeating-linear-gradient(
                -45deg,
                #CBD5D1,
                #CBD5D1 3px,
                transparent 3px,
                transparent 7px
            );
        }

        /* Donezo active sidebar item with left vertical green bar */
        .sidebar-item {
            position: relative;
            transition: all 0.15s ease;
        }
        .sidebar-item.active {
            color: #111827;
            font-weight: 700;
            background-color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(17, 94, 59, 0.05);
        }
        .sidebar-item.active::before {
            content: "";
            position: absolute;
            left: -16px;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 26px;
            background-color: #115E3B;
            border-radius: 0 9999px 9999px 0;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5D1;
            border-radius: 9999px;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen antialiased py-3 px-2 sm:py-6 sm:px-5 lg:px-8 flex items-center justify-center">

    <!-- Main Donezo-Inspired Floating Shell -->
    <div class="w-full max-w-[1320px] bg-[#F7F8F7] rounded-[26px] shadow-[0_24px_60px_rgba(16,40,28,0.09)] border border-white overflow-hidden flex min-h-[780px] relative">

        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-black/35 z-30 hidden lg:hidden"></div>

        <!-- Left Sidebar (Full height on left, matching Donezo) -->
        <aside id="app-sidebar"
               class="fixed lg:static inset-y-0 left-0 z-40 w-[264px] shrink-0 bg-[#F7F8F7] border-r border-[#EAECEB] flex flex-col justify-between py-6 px-4 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">

            <div>
                <!-- Brand Logo -->
                <a href="{{ auth()->check() ? route('bengkel.index') : route('wilayah.index') }}"
                   class="flex items-center gap-2.5 px-2 mb-7 group">
                    <span class="w-9 h-9 rounded-full border-2 border-[#115E3B] bg-[#E7F3EC] text-[#115E3B] flex items-center justify-center shrink-0 group-hover:bg-[#115E3B] group-hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l2-4.5A1.5 1.5 0 018.4 5.5h7.2a1.5 1.5 0 011.4 1l2 4.5M3 12.5C3 11.67 3.67 11 4.5 11h15c.83 0 1.5.67 1.5 1.5v4h-2V18a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1.5H8V18a1 1 0 01-1 1H6a1 1 0 01-1-1v-1.5H3v-4z"/>
                            <circle cx="6.5" cy="13.8" r="1" fill="currentColor" stroke="none"/>
                            <circle cx="17.5" cy="13.8" r="1" fill="currentColor" stroke="none"/>
                            <path stroke-linecap="round" d="M10 14h4"/>
                        </svg>
                    </span>
                    <span class="text-[15px] font-extrabold tracking-tight text-[#111827] leading-tight">
                        Rental Car <span class="text-[#115E3B]">Hub</span>
                    </span>
                </a>

                <!-- MENU Section -->
                <div class="mb-5">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#9CA3AF] mb-2">Menu</p>
                    <nav class="space-y-1">
                        @auth
                            <a href="{{ route('bengkel.index') }}"
                               class="sidebar-item flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('bengkel.index') ? 'active' : '' }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <svg class="w-[17px] h-[17px] shrink-0 {{ request()->routeIs('bengkel.index') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                                    </svg>
                                    <span class="whitespace-nowrap">Dashboard Bengkel</span>
                                </span>
                                <span class="w-[48px] text-center py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold shrink-0">MITRA</span>
                            </a>
                        @endauth

                        <a href="{{ route('paket.index') }}"
                           class="sidebar-item flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('paket.*') ? 'active' : '' }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-[17px] h-[17px] shrink-0 {{ request()->routeIs('paket.*') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="whitespace-nowrap">Dashboard Paket</span>
                            </span>
                            <span class="w-[48px] text-center py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold shrink-0">RENTAL</span>
                        </a>

                        <a href="{{ route('kendaraan.daftar') }}"
                           class="sidebar-item flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('kendaraan.daftar', 'kendaraan.edit') ? 'active' : '' }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-[17px] h-[17px] shrink-0 {{ request()->routeIs('kendaraan.daftar', 'kendaraan.edit') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l2-4.5A1.5 1.5 0 018.4 5.5h7.2a1.5 1.5 0 011.4 1l2 4.5M3 12.5C3 11.67 3.67 11 4.5 11h15c.83 0 1.5.67 1.5 1.5v4h-2V18a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1.5H8V18a1 1 0 01-1 1H6a1 1 0 01-1-1v-1.5H3v-4z"/>
                                </svg>
                                <span class="whitespace-nowrap">Dashboard Armada</span>
                            </span>
                            <span class="w-[48px] text-center py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold shrink-0">MOBIL</span>
                        </a>

                        @auth
                            @can('manage-bengkel')
                                <a href="{{ route('bengkel.create') }}"
                                   class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('bengkel.create', 'bengkel.edit') ? 'active' : '' }}">
                                    <span class="flex items-center gap-3">
                                        <svg class="w-[17px] h-[17px] {{ request()->routeIs('bengkel.create', 'bengkel.edit') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>{{ request()->routeIs('bengkel.edit') ? 'Edit Bengkel' : 'Tambah Bengkel' }}</span>
                                    </span>
                                </a>
                            @endcan
                        @endauth

                        @can('tambah-kendaraan')
                            <a href="{{ route('kendaraan.create') }}"
                               class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('kendaraan.create') ? 'active' : '' }}">
                                <span class="flex items-center gap-3">
                                    <svg class="w-[17px] h-[17px] {{ request()->routeIs('kendaraan.create') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah Kendaraan</span>
                                </span>
                            </a>
                        @endcan
                    </nav>
                </div>

                <!-- FITUR TERPISAH Section (Cuaca & Wilayah terpisah jelas) -->
                <div class="mb-5">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#9CA3AF] mb-2">Informasi</p>
                    <nav class="space-y-1">
                        <a href="{{ route('wilayah.index') }}"
                           class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('wilayah.index') ? 'active' : '' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[17px] h-[17px] {{ request()->routeIs('wilayah.index') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                <span>Cakupan Wilayah</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#115E3B] text-white text-[9px] font-bold">ID</span>
                        </a>

                        <a href="{{ route('cuaca.index') }}"
                           class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('cuaca.index') ? 'active' : '' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[17px] h-[17px] {{ request()->routeIs('cuaca.index') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                                </svg>
                                <span>Prakiraan Cuaca</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold">BMKG</span>
                        </a>

                        <a href="{{ route('kurs.index') }}"
                           class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('kurs.index') ? 'active' : '' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[17px] h-[17px] {{ request()->routeIs('kurs.index') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Kurs Mata Uang</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold">FX</span>
                        </a>
                    </nav>
                </div>

                <!-- GENERAL Section -->
                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#9CA3AF] mb-2">General</p>
                    <nav class="space-y-1">
                        @auth
                            <a href="{{ route('profile.edit') }}"
                               class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <svg class="w-[17px] h-[17px] {{ request()->routeIs('profile.*') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Profil Saya</span>
                            </a>

                            @can('manage-users')
                                <a href="{{ route('users.index') }}"
                                   class="sidebar-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-white/70 {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <span class="flex items-center gap-3">
                                        <svg class="w-[17px] h-[17px] {{ request()->routeIs('users.*') ? 'text-[#115E3B]' : 'text-[#9CA3AF]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        <span>Kelola User</span>
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded-md bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold">ADMIN</span>
                                </a>
                            @endcan

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-rose-600 hover:bg-white/70 text-left cursor-pointer">
                                    <svg class="w-[17px] h-[17px] text-[#9CA3AF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#115E3B] hover:bg-white/70">
                                <svg class="w-[17px] h-[17px] text-[#9CA3AF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                <span>Login Sistem</span>
                            </a>
                        @endauth
                    </nav>
                </div>
            </div>

            <!-- Bottom Dark Forest Promo / Status Card (Matching Donezo bottom-left card) -->
            <div class="mt-6 rounded-2xl bg-gradient-to-br from-[#072417] via-[#0F4C2F] to-[#136841] p-4 text-white relative overflow-hidden">
                <!-- Subtle curved waves -->
                <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" viewBox="0 0 200 160" fill="none">
                    <path d="M-20 120 Q50 70 120 110 T230 90" stroke="#4ADE80" stroke-width="18"/>
                    <path d="M-20 145 Q60 95 140 135 T230 115" stroke="#22C55E" stroke-width="12"/>
                </svg>

                <div class="relative z-10">
                    <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l2-4.5A1.5 1.5 0 018.4 5.5h7.2a1.5 1.5 0 011.4 1l2 4.5M3 12.5C3 11.67 3.67 11 4.5 11h15c.83 0 1.5.67 1.5 1.5v4h-2V18a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1.5H8V18a1 1 0 01-1 1H6a1 1 0 01-1-1v-1.5H3v-4z"/>
                            <circle cx="6.5" cy="13.8" r="0.9" fill="currentColor" stroke="none"/>
                            <circle cx="17.5" cy="13.8" r="0.9" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <p class="text-sm font-bold leading-snug">Rental Car Hub</p>
                    <p class="text-[11px] text-white/75 mt-1 mb-3.5">
                        @auth
                            Aktif sebagai {{ strtoupper(auth()->user()->role ?? 'user') }}
                        @else
                            Akses cepat informasi publik
                        @endauth
                    </p>
                    @auth
                        @can('manage-bengkel')
                            <a href="{{ route('bengkel.create') }}"
                               class="block w-full text-center py-2 rounded-full bg-[#198C56] hover:bg-[#22A466] text-white text-[11px] font-bold transition">
                                + Input Bengkel
                            </a>
                        @else
                            <a href="{{ route('cuaca.index') }}"
                               class="block w-full text-center py-2 rounded-full bg-[#198C56] hover:bg-[#22A466] text-white text-[11px] font-bold transition">
                                Pantau Cuaca
                            </a>
                        @endcan
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full text-center py-2 rounded-full bg-[#198C56] hover:bg-[#22A466] text-white text-[11px] font-bold transition">
                            Masuk Akun
                        </a>
                    @endauth
                </div>
            </div>
        </aside>

        <!-- Right Content Column -->
        <div class="flex-1 flex flex-col min-w-0 bg-[#F7F8F7]">

            <!-- Top Header Bar (Search + Separate Quick Icons + Profile) -->
            <header class="px-5 sm:px-7 py-4 flex items-center justify-between gap-4 border-b border-[#EAECEB]">
                <div class="flex items-center gap-3 flex-1">
                    <button type="button" id="mobile-menu-btn" aria-label="Toggle Menu"
                            class="lg:hidden p-2 rounded-xl bg-white border border-[#EAECEB] text-[#115E3B]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Search Pill (Matching Donezo "Search task ⌘F") -->
                    <div class="hidden sm:flex items-center justify-between w-full max-w-[360px] bg-white border border-[#EAECEB] rounded-full px-4 py-2 focus-within:ring-2 focus-within:ring-[#115E3B]/20 transition">
                        <div class="flex items-center gap-2.5 flex-1">
                            <svg class="w-4 h-4 text-[#9CA3AF] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text"
                                   id="global-search-input"
                                   placeholder="@yield('search-placeholder', 'Cari data...')"
                                   class="w-full bg-transparent text-xs font-medium text-[#111827] placeholder-[#9CA3AF] focus:outline-none">
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-[#F3F4F6] text-[10px] font-bold text-[#6B7280] shrink-0">/</span>
                    </div>
                </div>

                <!-- Right Icons & Profile -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <!-- Separate Wilayah Shortcut -->
                    <a href="{{ route('wilayah.index') }}" title="Cakupan Wilayah"
                       class="w-9 h-9 rounded-full bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 flex items-center justify-center text-[#4B5563] hover:text-[#115E3B] transition {{ request()->routeIs('wilayah.index') ? 'ring-2 ring-[#115E3B]/25 text-[#115E3B]' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </a>

                    <!-- Separate Cuaca Shortcut -->
                    <a href="{{ route('cuaca.index') }}" title="Prakiraan Cuaca BMKG"
                       class="w-9 h-9 rounded-full bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 flex items-center justify-center text-[#4B5563] hover:text-[#115E3B] transition {{ request()->routeIs('cuaca.index') ? 'ring-2 ring-[#115E3B]/25 text-[#115E3B]' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                        </svg>
                    </a>

                    <!-- Separate Kurs Shortcut -->
                    <a href="{{ route('kurs.index') }}" title="Kurs Mata Uang"
                       class="w-9 h-9 rounded-full bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 flex items-center justify-center text-[#4B5563] hover:text-[#115E3B] transition {{ request()->routeIs('kurs.index') ? 'ring-2 ring-[#115E3B]/25 text-[#115E3B]' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </a>

                    @auth
                        <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
                           class="flex items-center gap-2.5 pl-2 group">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#115E3B] to-[#22A466] text-white flex items-center justify-center text-xs font-extrabold shadow-xs group-hover:ring-2 group-hover:ring-[#115E3B]/30 transition">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div class="hidden md:block leading-tight">
                                <p class="text-xs font-bold text-[#111827] group-hover:text-[#115E3B] transition">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-[#6B7280] truncate max-w-[160px]">{{ auth()->user()->email }}</p>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-full bg-[#115E3B] hover:bg-[#157347] text-white text-xs font-bold transition">
                            Login
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Main Page Body -->
            <main class="flex-1 p-5 sm:p-7 overflow-y-auto">
                @if(session('success'))
                    <div class="mb-5 flex items-center justify-between gap-3 bg-white border border-[#115E3B]/20 text-[#115E3B] px-4 py-3 rounded-2xl shadow-xs text-xs sm:text-sm font-medium">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#E7F3EC] text-[#115E3B] flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#9CA3AF] hover:text-[#111827] text-xs font-bold px-2">✕</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 flex items-center justify-between gap-3 bg-white border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl shadow-xs text-xs sm:text-sm font-medium">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#9CA3AF] hover:text-[#111827] text-xs font-bold px-2">✕</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const searchInput = document.getElementById('global-search-input');

            if (btn && sidebar && backdrop) {
                function toggleMenu(open) {
                    sidebar.classList.toggle('-translate-x-full', !open);
                    backdrop.classList.toggle('hidden', !open);
                }
                btn.addEventListener('click', () => {
                    toggleMenu(sidebar.classList.contains('-translate-x-full'));
                });
                backdrop.addEventListener('click', () => toggleMenu(false));
            }

            // Focus search on '/' key when not typing in an input
            document.addEventListener('keydown', (e) => {
                if (e.key === '/' && searchInput && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                    e.preventDefault();
                    searchInput.focus();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
