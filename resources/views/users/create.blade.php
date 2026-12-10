@extends('layouts.app')

@section('title', 'Tambah User Baru')
@section('search-placeholder', 'Cari di sistem...')

@section('content')
<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Tambah User Baru</h1>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase">Khusus Admin</span>
        </div>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Buat akun pengguna baru beserta hak akses perannya di dalam sistem.
        </p>
    </div>

    <a href="{{ route('users.index') }}"
       class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
        &larr; Kembali ke Daftar User
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

    <!-- Form Card -->
    <section class="xl:col-span-8 bg-white border border-[#EAECEB] rounded-2xl p-6">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Budi Santoso"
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
                           value="{{ old('email') }}"
                           placeholder="contoh@bengkel.com"
                           required
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('email') border-rose-500 @enderror">
                    @error('email')
                        <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="role" class="block text-xs font-bold text-[#374151] mb-1.5">
                    Role / Hak Akses <span class="text-rose-500">*</span>
                </label>
                <select name="role"
                        id="role"
                        required
                        class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('role') border-rose-500 @enderror">
                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User (Read-Only)</option>
                    <option value="karyawan" {{ old('role') === 'karyawan' ? 'selected' : '' }}>Karyawan (Read-Only)</option>
                    <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager (Tambah & Edit Bengkel)</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Full Akses & Kelola User)</option>
                </select>
                @error('role')
                    <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Password <span class="text-rose-500">*</span>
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
                        Konfirmasi Password <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           placeholder="Ulangi password"
                           required
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-4 border-t border-[#EAECEB]">
                <a href="{{ route('users.index') }}"
                   class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    Simpan User
                </button>
            </div>
        </form>
    </section>

    <!-- Role Info Guide Card -->
    <aside class="xl:col-span-4 rounded-2xl bg-gradient-to-br from-[#072417] via-[#0F4C2F] to-[#136841] p-5 text-white relative overflow-hidden">
        <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" viewBox="0 0 240 200" fill="none">
            <path d="M-20 130 Q60 70 140 110 T260 90" stroke="#4ADE80" stroke-width="18"/>
        </svg>
        <div class="relative z-10 space-y-3">
            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-white/75">Panduan Hak Akses</p>
            <div class="bg-white/10 rounded-xl p-3 text-xs space-y-2">
                <p><strong class="text-emerald-300">Admin:</strong> CRUD penuh bengkel & manajemen user.</p>
                <p><strong class="text-emerald-300">Manager:</strong> Tambah & ubah bengkel tanpa hapus.</p>
                <p><strong class="text-emerald-300">Karyawan / User:</strong> Melihat data & memperbarui profil sendiri.</p>
            </div>
        </div>
    </aside>

</div>
@endsection
