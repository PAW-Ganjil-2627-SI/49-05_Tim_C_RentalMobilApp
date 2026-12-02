@extends('layouts.app')

@section('title', 'Kelola User')
@section('search-placeholder', 'Cari nama, email, atau role user...')

@section('content')
@php
    $totalUsers = $users->count();
    $adminCount = $users->where('role', 'admin')->count();
    $managerCount = $users->where('role', 'manager')->count();
    $staffCount = $users->whereIn('role', ['karyawan', 'user'])->count();
@endphp

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Kelola User</h1>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase">Khusus Admin</span>
        </div>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Tambahkan dan kelola akun pengguna sistem berdasarkan peran akses.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        <a href="{{ route('users.create') }}"
           class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold shadow-xs transition">
            + Tambah User
        </a>
        <a href="{{ route('bengkel.index') }}"
           class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
            &larr; Dashboard
        </a>
    </div>
</div>

<!-- 4 KPI Stat Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <div class="rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Total User</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold mb-2">{{ $totalUsers }}</div>
        <span class="text-[11px] text-white/80">Akun terdaftar dalam sistem</span>
    </div>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Administrator</span>
            <span class="px-2 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Full</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $adminCount }}</div>
        <span class="text-[11px] text-[#6B7280]">Akses penuh + kelola user</span>
    </div>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Manager</span>
            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Mitra</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $managerCount }}</div>
        <span class="text-[11px] text-[#6B7280]">Tambah & edit data bengkel</span>
    </div>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Karyawan & User</span>
            <span class="px-2 py-0.5 rounded-full bg-[#F3F4F6] text-[#374151] text-[10px] font-bold">Read</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $staffCount }}</div>
        <span class="text-[11px] text-[#6B7280]">Akses lihat data bengkel</span>
    </div>
</section>

<!-- Users Table Card -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111827]">Daftar Pengguna Sistem</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                    <span id="user-visible-count">{{ $totalUsers }}</span> akun
                </span>
            </div>
            <p class="text-xs text-[#6B7280] mt-0.5">
                Halaman ini hanya dapat diakses oleh Administrator untuk menambah atau menghapus akun user.
            </p>
        </div>

        <a href="{{ route('users.create') }}"
           class="px-4 py-2 rounded-full bg-[#0B3B25] hover:bg-[#115E3B] text-white text-xs font-bold transition">
            + Tambah User
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-y border-[#F1F3F2] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3.5 px-3 w-12">NO</th>
                    <th class="py-3.5 px-3">NAMA PENGGUNA</th>
                    <th class="py-3.5 px-3">EMAIL</th>
                    <th class="py-3.5 px-3">ROLE</th>
                    <th class="py-3.5 px-3">TERDAFTAR</th>
                    <th class="py-3.5 px-3 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F3F2] text-xs sm:text-[13px]">
                @forelse ($users as $index => $u)
                    <tr class="user-row hover:bg-[#F8FAF9] transition"
                        data-search="{{ strtolower($u->name . ' ' . $u->email . ' ' . $u->role) }}">
                        <td class="py-4 px-3 font-semibold text-[#6B7280]">{{ $index + 1 }}</td>
                        <td class="py-4 px-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-[#F3F5F4] border border-[#EAECEB] text-[#115E3B] flex items-center justify-center font-extrabold text-xs shrink-0">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </span>
                                <span class="font-bold text-[#111827]">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-3 text-[#4B5563]">{{ $u->email }}</td>
                        <td class="py-4 px-3">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-[#115E3B] text-white' : ($u->role === 'manager' ? 'bg-amber-100 text-amber-800' : 'bg-[#E7F3EC] text-[#115E3B]') }}">
                                {{ $u->role ?? 'user' }}
                            </span>
                        </td>
                        <td class="py-4 px-3 text-[#6B7280] whitespace-nowrap">
                            {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="py-4 px-3 text-right whitespace-nowrap">
                            @if($u->id === auth()->id())
                                <span class="px-3 py-1 rounded-full bg-[#F3F4F6] text-[#6B7280] text-[11px] font-semibold">
                                    Akun Anda
                                </span>
                            @else
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus user {{ $u->name }}?')"
                                            class="px-3.5 py-1 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-sm text-[#6B7280]">
                            Belum ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const globalSearch = document.getElementById('global-search-input');
        const countEl = document.getElementById('user-visible-count');
        globalSearch?.addEventListener('input', () => {
            const q = (globalSearch.value || '').trim().toLowerCase();
            let visible = 0;
            document.querySelectorAll('.user-row').forEach(row => {
                const show = !q || (row.dataset.search || '').includes(q);
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (countEl) countEl.textContent = visible;
        });
    })();
</script>
@endpush
