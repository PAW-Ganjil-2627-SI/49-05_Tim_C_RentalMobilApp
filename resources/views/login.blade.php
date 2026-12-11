<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — Rental Car Hub</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #E7ECEA;
            color: #111827;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-[920px] bg-[#F7F8F7] rounded-[26px] shadow-[0_24px_60px_rgba(16,40,28,0.1)] border border-white overflow-hidden grid grid-cols-1 md:grid-cols-12">

        <!-- Left Dark Forest Brand Card (Matching Donezo dark green gradient cards) -->
        <div class="md:col-span-5 bg-gradient-to-br from-[#072417] via-[#0F4C2F] to-[#136841] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" viewBox="0 0 240 240" fill="none">
                <path d="M-20 170 Q70 90 160 150 T270 120" stroke="#4ADE80" stroke-width="24"/>
                <path d="M-20 205 Q80 125 180 185 T270 155" stroke="#22C55E" stroke-width="16"/>
            </svg>

            <div class="relative z-10">
                <div class="flex items-center gap-2.5 mb-8">
                    <span class="w-9 h-9 rounded-full bg-white/15 border border-white/25 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l2-4.5A1.5 1.5 0 018.4 5.5h7.2a1.5 1.5 0 011.4 1l2 4.5M3 12.5C3 11.67 3.67 11 4.5 11h15c.83 0 1.5.67 1.5 1.5v4h-2V18a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1.5H8V18a1 1 0 01-1 1H6a1 1 0 01-1-1v-1.5H3v-4z"/>
                            <circle cx="6.5" cy="13.8" r="1" fill="currentColor" stroke="none"/>
                            <circle cx="17.5" cy="13.8" r="1" fill="currentColor" stroke="none"/>
                            <path stroke-linecap="round" d="M10 14h4"/>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight">Rental Car Hub</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold leading-snug tracking-tight">
                    Kelola Mitra Bengkel Secara Terstruktur.
                </h1>
                <p class="text-xs sm:text-sm text-white/75 mt-3 leading-relaxed">
                    Portal Rental Car Hub untuk pengelolaan data bengkel mitra, pemantauan cakupan wilayah, dan informasi prakiraan cuaca BMKG.
                </p>
            </div>

            <!-- Separate Quick Links for Public Features -->
            <div class="relative z-10 mt-8 pt-5 border-t border-white/15 space-y-2.5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-white/65">Akses Publik Terpisah</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('wilayah.index') }}"
                       class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                        Cakupan Wilayah &rarr;
                    </a>
                    <a href="{{ route('cuaca.index') }}"
                       class="px-3.5 py-1.5 rounded-full bg-[#198C56] hover:bg-[#22A466] text-white text-xs font-semibold transition">
                        Prakiraan Cuaca &rarr;
                    </a>
                    <a href="{{ route('kurs.index') }}"
                       class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                        Kurs Mata Uang &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Right White Login Card -->
        <div class="md:col-span-7 bg-white p-8 sm:p-11 flex flex-col justify-center">
            <div class="mb-7">
                <span class="inline-block px-3 py-1 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase tracking-wider mb-2">
                    Autentikasi Sistem
                </span>
                <h2 class="text-2xl font-extrabold text-[#111827] tracking-tight">Masuk ke Dashboard</h2>
                <p class="text-xs sm:text-sm text-[#6B7280] mt-1">Masukkan email dan password akun bengkel Anda.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-2xl bg-[#E7F3EC] border border-[#115E3B]/20 text-[#115E3B] text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-[#374151] mb-1.5">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="admin@bengkel.com"
                           required
                           autofocus
                           class="w-full px-4 py-3 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] placeholder-[#9CA3AF] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#374151] mb-1.5">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="••••••••"
                           required
                           class="w-full px-4 py-3 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] placeholder-[#9CA3AF] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm transition cursor-pointer">
                        Login
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
