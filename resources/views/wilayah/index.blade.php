@extends('layouts.app')

@section('title', 'Cakupan Wilayah Mitra')
@section('search-placeholder', 'Cari nama atau kode provinsi...')

@section('content')
@php
    $sumateraCount = collect($provinsi)->filter(fn($p) => (int)$p['id'] >= 11 && (int)$p['id'] <= 21)->count();
    $jawaCount = collect($provinsi)->filter(fn($p) => (int)$p['id'] >= 31 && (int)$p['id'] <= 53)->count();
    $timurCount = collect($provinsi)->filter(fn($p) => (int)$p['id'] >= 61)->count();
@endphp

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Cakupan Wilayah</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Daftar provinsi Indonesia dari API Publik Emsifa untuk pemetaan wilayah mitra bengkel.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        <button type="button" id="reset-provinsi-btn"
                class="px-4 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition cursor-pointer">
            Reset Filter
        </button>
        <a href="{{ url('/bengkel') }}"
           class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] text-white text-xs font-bold transition">
            &larr; Dashboard
        </a>
    </div>
</div>

<!-- Section 1: 4 Region KPI Filter Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <button type="button" data-region="all"
            class="region-kpi text-left rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm hover:brightness-105 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Total Provinsi</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold mb-2">{{ $totalProvinsi }}</div>
        <span class="text-[11px] text-white/80">Seluruh wilayah Indonesia</span>
    </button>

    <button type="button" data-region="sumatera"
            class="region-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Pulau Sumatera</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $sumateraCount }}</div>
        <span class="px-2 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Kode 11–21</span>
    </button>

    <button type="button" data-region="jawa"
            class="region-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Jawa, Bali & Nusa</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $jawaCount }}</div>
        <span class="px-2 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Kode 31–53</span>
    </button>

    <button type="button" data-region="timur"
            class="region-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Kalimantan & Timur</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $timurCount }}</div>
        <span class="px-2 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Kode 61–94</span>
    </button>
</section>

<!-- Section 2: Daftar Provinsi Table Card -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-2">
            <h2 class="text-sm font-bold text-[#111827]">
                Daftar Provinsi Indonesia (<span id="provinsi-count">{{ $totalProvinsi }}</span>)
            </h2>
            <span id="active-region-badge" class="hidden px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase"></span>
        </div>

        <input type="text"
               id="mobile-search-provinsi"
               placeholder="Cari provinsi..."
               class="sm:hidden px-3 py-1.5 rounded-full bg-[#F7F8F7] border border-[#EAECEB] text-xs w-36 focus:outline-none">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EAECEB] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3 px-3 w-16">No</th>
                    <th class="py-3 px-3 w-36">Kode Provinsi</th>
                    <th class="py-3 px-3">Nama Provinsi</th>
                    <th class="py-3 px-3">Kawasan</th>
                </tr>
            </thead>
            <tbody class="text-xs sm:text-[13px] divide-y divide-[#F1F3F2]">
                @foreach ($provinsi as $index => $item)
                    @php
                        $code = (int) $item['id'];
                        if ($code >= 11 && $code <= 21) {
                            $region = 'sumatera';
                            $regionLabel = 'Pulau Sumatera';
                        } elseif ($code >= 31 && $code <= 53) {
                            $region = 'jawa';
                            $regionLabel = 'Jawa, Bali & Nusa';
                        } else {
                            $region = 'timur';
                            $regionLabel = 'Kalimantan & Timur';
                        }
                    @endphp
                    <tr class="provinsi-row hover:bg-[#F8FAF9] transition"
                        data-name="{{ strtolower($item['name']) }}"
                        data-id="{{ strtolower($item['id']) }}"
                        data-region="{{ $region }}">
                        <td class="py-3 px-3 font-semibold text-[#6B7280]">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">
                            <span class="px-2.5 py-1 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                                {{ $item['id'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 font-bold text-[#111827]">{{ $item['name'] }}</td>
                        <td class="py-3 px-3 text-[#6B7280]">{{ $regionLabel }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="empty-provinsi-state" class="hidden py-8 text-center text-xs text-[#6B7280]">
        Tidak ada provinsi yang cocok dengan pencarian Anda.
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const globalSearch = document.getElementById('global-search-input');
        const mobileSearch = document.getElementById('mobile-search-provinsi');
        const regionBtns = document.querySelectorAll('.region-kpi');
        const resetBtn = document.getElementById('reset-provinsi-btn');
        const countEl = document.getElementById('provinsi-count');
        const regionBadge = document.getElementById('active-region-badge');
        const emptyEl = document.getElementById('empty-provinsi-state');
        let activeRegion = 'all';

        function applyFilter() {
            const q = ((globalSearch?.value || '') || (mobileSearch?.value || '')).trim().toLowerCase();
            const rows = document.querySelectorAll('.provinsi-row');
            let visible = 0;

            rows.forEach(row => {
                const name = row.dataset.name || '';
                const id = row.dataset.id || '';
                const region = row.dataset.region || '';
                const show = (!q || name.includes(q) || id.includes(q)) && (activeRegion === 'all' || region === activeRegion);
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (countEl) countEl.textContent = visible;
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
            if (regionBadge) {
                if (activeRegion === 'all') {
                    regionBadge.classList.add('hidden');
                } else {
                    regionBadge.textContent = activeRegion;
                    regionBadge.classList.remove('hidden');
                }
            }
        }

        globalSearch?.addEventListener('input', () => {
            if (mobileSearch) mobileSearch.value = globalSearch.value;
            applyFilter();
        });
        mobileSearch?.addEventListener('input', () => {
            if (globalSearch) globalSearch.value = mobileSearch.value;
            applyFilter();
        });

        regionBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeRegion = btn.dataset.region;
                applyFilter();
            });
        });

        resetBtn?.addEventListener('click', () => {
            if (globalSearch) globalSearch.value = '';
            if (mobileSearch) mobileSearch.value = '';
            activeRegion = 'all';
            applyFilter();
        });
    })();
</script>
@endpush
