@extends('layouts.app')

@section('title', 'Daftar Armada Kendaraan')
@section('search-placeholder', 'Cari nomor plat, merk, tahun, atau transmisi...')

@section('content')
@php
    $total = $kendaraan->count();
    $autoCount = $kendaraan->where('Tipe_Transmisi', 'Automatic')->count();
    $manualCount = $kendaraan->where('Tipe_Transmisi', 'Manual')->count();
    $merkCount = $kendaraan->pluck('Merk')->map(fn($m) => strtolower(trim((string) $m)))->unique()->count();
@endphp

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Armada Kendaraan</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Daftar kendaraan operasional yang terdaftar pada sistem Rental Car Hub.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        @can('tambah-kendaraan')
            <a href="{{ route('kendaraan.create') }}"
               class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold flex items-center gap-1.5 shadow-xs transition">
                <span>+ Tambah Kendaraan</span>
            </a>
        @endcan
        <button type="button" id="reset-kendaraan-filter"
                class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition cursor-pointer">
            Reset Filter
        </button>
    </div>
</div>

<!-- 4 KPI Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <button type="button" data-transmisi=""
            class="transmisi-kpi text-left rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm transition hover:brightness-105 cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Total Kendaraan</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2">{{ $total }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-white/80">
            <span class="px-1.5 py-0.5 rounded bg-white/15 text-[10px] font-bold">Aktif</span>
            <span>Unit terdaftar di armada</span>
        </div>
    </button>

    <button type="button" data-transmisi="automatic"
            class="transmisi-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Transmisi Automatic</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $autoCount }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Filter</span>
            <span>Unit transmisi otomatis</span>
        </div>
    </button>

    <button type="button" data-transmisi="manual"
            class="transmisi-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Transmisi Manual</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $manualCount }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Filter</span>
            <span>Unit transmisi manual</span>
        </div>
    </button>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Variasi Merk</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $merkCount }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Merk</span>
            <span>Merek kendaraan tersedia</span>
        </div>
    </div>
</section>

<!-- Table Section -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5 sm:p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111827]">Data Armada Kendaraan</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                    <span id="kendaraan-visible-count">{{ $total }}</span> unit
                </span>
            </div>
            <p class="text-xs text-[#6B7280] mt-0.5">
                Kelola nomor plat, merk, tahun pembuatan, dan tipe transmisi kendaraan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <input type="text"
                   id="mobile-search-kendaraan"
                   placeholder="Cari kendaraan..."
                   class="sm:hidden px-3.5 py-2 rounded-full bg-[#F7F8F7] border border-[#E5E7EB] text-xs w-40 focus:outline-none">

            <select id="filter-transmisi"
                    class="px-4 py-2 rounded-full bg-white border border-[#E5E7EB] text-xs font-semibold text-[#374151] focus:outline-none focus:ring-2 focus:ring-[#115E3B]/20 cursor-pointer">
                <option value="">Semua Transmisi</option>
                <option value="automatic">Automatic</option>
                <option value="manual">Manual</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-y border-[#F1F3F2] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3.5 px-3 w-12">NO</th>
                    <th class="py-3.5 px-3">NOMOR PLAT</th>
                    <th class="py-3.5 px-3">MERK</th>
                    <th class="py-3.5 px-3 text-center">TAHUN PEMBUATAN</th>
                    <th class="py-3.5  px-3 text-center">TIPE TRANSMISI</th>
                    @auth
                        <th class="py-3.5 px-3 text-right">AKSI</th>
                    @endauth
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F3F2] text-xs sm:text-[13px]">
                @forelse ($kendaraan as $item)
                    <tr class="kendaraan-row hover:bg-[#F9FBFA] transition"
                        data-search="{{ strtolower($item->Nomor_Plat . ' ' . $item->Merk . ' ' . $item->Tahun_Pembuatan . ' ' . $item->Tipe_Transmisi) }}"
                        data-transmisi="{{ strtolower($item->Tipe_Transmisi) }}">
                        <td class="py-3.5 px-3 font-semibold text-[#6B7280]">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-3 font-bold text-[#111827] whitespace-nowrap">{{ $item->Nomor_Plat }}</td>
                        <td class="py-3.5 px-3 font-medium text-[#374151]">{{ $item->Merk }}</td>
                        <td class="py-3.5 px-3 text-center font-semibold text-[#374151]">{{ $item->Tahun_Pembuatan }}</td>
                        <td class="py-3.5 px-3 text-center">
                            @if ($item->Tipe_Transmisi === 'Automatic')
                                <span class="px-2.5 py-1 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                                    {{ $item->Tipe_Transmisi }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-[#F3F4F6] text-[#374151] text-[11px] font-bold">
                                    {{ $item->Tipe_Transmisi }}
                                </span>
                            @endif
                        </td>
                        @auth
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @can('update', $item)
                                        <a href="{{ route('kendaraan.edit', $item) }}"
                                           class="px-3 py-1.5 rounded-full bg-[#E7F3EC] hover:bg-[#115E3B] text-[#115E3B] hover:text-white text-[11px] font-bold transition">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $item)
                                        <form action="{{ route('kendaraan.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kendaraan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-[11px] font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endauth
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::check() ? 6 : 5 }}" class="py-8 text-center text-xs text-[#6B7280]">
                            Belum ada data kendaraan.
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
        const mobileSearch = document.getElementById('mobile-search-kendaraan');
        const filterSelect = document.getElementById('filter-transmisi');
        const resetBtn = document.getElementById('reset-kendaraan-filter');
        const kpiBtns = document.querySelectorAll('.transmisi-kpi');
        const rows = document.querySelectorAll('.kendaraan-row');
        const countEl = document.getElementById('kendaraan-visible-count');

        function applyFilter() {
            const q = ((globalSearch && globalSearch.value) || (mobileSearch && mobileSearch.value) || '').trim().toLowerCase();
            const t = (filterSelect ? filterSelect.value : '').trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const matchSearch = !q || (row.dataset.search || '').includes(q);
                const matchTransmisi = !t || (row.dataset.transmisi || '') === t;
                const show = matchSearch && matchTransmisi;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (countEl) countEl.textContent = visible;
        }

        if (globalSearch) {
            globalSearch.addEventListener('input', (e) => {
                if (mobileSearch) mobileSearch.value = e.target.value;
                applyFilter();
            });
        }

        if (mobileSearch) {
            mobileSearch.addEventListener('input', (e) => {
                if (globalSearch) globalSearch.value = e.target.value;
                applyFilter();
            });
        }

        if (filterSelect) {
            filterSelect.addEventListener('change', applyFilter);
        }

        kpiBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (filterSelect) filterSelect.value = btn.dataset.transmisi || '';
                applyFilter();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (globalSearch) globalSearch.value = '';
                if (mobileSearch) mobileSearch.value = '';
                if (filterSelect) filterSelect.value = '';
                applyFilter();
            });
        }
    })();
</script>
@endpush
