@extends('layouts.app')

@section('title', 'Profil Saya')
@section('search-placeholder', 'Cari di sistem...')

@section('content')
<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Kelola informasi identitas akun dan perbarui password Anda.
        </p>
    </div>

    <a href="{{ route('bengkel.index') }}"
       class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
        &larr; Kembali ke Dashboard
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

    <!-- Left Column: Account Summary Card -->
    <aside class="xl:col-span-4 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-[#072417] via-[#0F4C2F] to-[#136841] p-6 text-white relative overflow-hidden">
            <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" viewBox="0 0 240 200" fill="none">
                <path d="M-20 140 Q60 80 140 120 T260 100" stroke="#4ADE80" stroke-width="18"/>
                <path d="M-20 175 Q70 115 150 155 T260 135" stroke="#22C55E" stroke-width="12"/>
            </svg>

            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-white text-[#115E3B] flex items-center justify-center text-xl font-extrabold shadow-md mb-3">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h2 class="text-lg font-extrabold">{{ $user->name }}</h2>
                <p class="text-xs text-white/75 mt-0.5">{{ $user->email }}</p>

                <span class="mt-3 px-3.5 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider">
                    Role: {{ $user->role ?? 'user' }}
                </span>

                @if($user->created_at)
                    <p class="text-[11px] text-white/65 mt-4">
                        Terdaftar sejak {{ $user->created_at->format('d M Y') }}
                    </p>
                @endif
            </div>
        </div>

        @can('manage-users')
            <div class="bg-white border border-[#EAECEB] rounded-2xl p-5">
                <p class="text-xs font-bold text-[#111827] mb-1">Akses Administrator</p>
                <p class="text-xs text-[#6B7280] mb-3.5 leading-relaxed">
                    Anda memiliki hak penuh untuk menambahkan dan mengelola akun pengguna lain.
                </p>
                <a href="{{ route('users.index') }}"
                   class="block w-full text-center py-2.5 rounded-full bg-[#E7F3EC] hover:bg-[#115E3B] text-[#115E3B] hover:text-white text-xs font-bold transition">
                    Kelola User &rarr;
                </a>
            </div>
        @endcan
    </aside>

    <!-- Right Column: Profile Info & Password Forms -->
    <div class="xl:col-span-8 space-y-5">

        <!-- Card 1: Informasi Profil -->
        <section class="bg-white border border-[#EAECEB] rounded-2xl p-6">
            <div class="mb-4 pb-3 border-b border-[#F1F3F2]">
                <h2 class="text-base font-extrabold text-[#111827]">Informasi Profil</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Perbarui nama tampilan dan alamat email akun Anda.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('name') border-rose-500 @enderror">
                        @error('name')
                            <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('email') border-rose-500 @enderror">
                        @error('email')
                            <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        <!-- Card 2: Perbarui Password -->
        <section class="bg-white border border-[#EAECEB] rounded-2xl p-6">
            <div class="mb-4 pb-3 border-b border-[#F1F3F2]">
                <h2 class="text-base font-extrabold text-[#111827]">Perbarui Password</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Pastikan akun Anda menggunakan password minimal 6 karakter.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Password Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           name="current_password"
                           id="current_password"
                           placeholder="Masukkan password saat ini"
                           required
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('current_password') border-rose-500 @enderror">
                    @error('current_password')
                        <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Password Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="Minimal 6 karakter"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('password') border-rose-500 @enderror">
                        @error('password')
                            <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Konfirmasi Password Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               placeholder="Ulangi password baru"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#0B3B25] hover:bg-[#115E3B] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Update Password
                    </button>
                </div>
            </form>
        </section>

    </div>

</div>
@endsection
