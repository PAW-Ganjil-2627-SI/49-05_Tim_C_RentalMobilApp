@extends('layouts.app')

@section('title', 'Prakiraan Cuaca BMKG')
@section('search-placeholder', 'Cari kondisi cuaca atau waktu...')

@section('content')
@php
    $firstForecast = $prakiraan[0] ?? null;
    $cerahCount = collect($prakiraan)->filter(function ($item) {
        $d = strtolower($item['weather_desc'] ?? '');
        return !str_contains($d, 'hujan') && !str_contains($d, 'petir');
    })->count();
    $hujanCount = count($prakiraan) - $cerahCount;
    $chartItems = array_slice($prakiraan, 0, 7);
@endphp

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Prakiraan Cuaca</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Data prakiraan cuaca BMKG untuk {{ $lokasi['desa'] }}, {{ $lokasi['kecamatan'] }}, {{ $lokasi['kotkab'] }}.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        <button type="button" id="reset-cuaca-btn"
                class="px-4 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition cursor-pointer">
            Semua Jadwal
        </button>
        <a href="{{ url('/bengkel') }}"
           class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] text-white text-xs font-bold transition">
            &larr; Dashboard
        </a>
    </div>
</div>

<!-- Section 1: 4 Weather KPI Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <button type="button" data-weather="all"
            class="weather-kpi text-left rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm hover:brightness-105 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Suhu Terdekat</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold mb-2">{{ $firstForecast ? $firstForecast['t'] . '°C' : '-' }}</div>
        <span class="text-[11px] text-white/80">{{ $firstForecast['weather_desc'] ?? 'Data BMKG' }}</span>
    </button>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Kelembapan</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">%</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $firstForecast['hu'] ?? '-' }}%</div>
        <span class="text-[11px] text-[#6B7280]">{{ $lokasi['kotkab'] }}</span>
    </div>

    <button type="button" data-weather="cerah"
            class="weather-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Cerah / Berawan</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $cerahCount }}</div>
        <span class="px-2 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Filter Kondusif</span>
    </button>

    <button type="button" data-weather="hujan"
            class="weather-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Potensi Hujan</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold text-[#111827] mb-2">{{ $hujanCount }}</div>
        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Filter Siaga</span>
    </button>
</section>

<!-- Section 2: Temperature Capsule Chart + Lokasi BMKG Details -->
<section class="grid grid-cols-1 xl:grid-cols-12 gap-4 mb-5">
    <!-- Temperature Capsule Bars -->
    <div class="xl:col-span-6 bg-white border border-[#EAECEB] rounded-2xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#111827]">Grafik Suhu Prakiraan</h2>
            <span class="text-[11px] font-semibold text-[#6B7280]">WIB (°C)</span>
        </div>

        <div class="flex items-end justify-between gap-2.5 h-36 pt-5 px-1">
            @forelse ($chartItems as $idx => $slot)
                @php
                    $temp = (int) ($slot['t'] ?? 25);
                    $heightPx = max(44, min(116, $temp * 3));
                    $jam = \Carbon\Carbon::parse($slot['datetime'])->timezone('Asia/Jakarta')->format('H:i');
                    $isPeak = $idx === 0;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2">
                    <span class="text-[10px] font-bold {{ $isPeak ? 'text-[#115E3B]' : 'text-[#6B7280]' }}">{{ $temp }}°</span>
                    <div class="w-full max-w-[34px] rounded-full {{ $isPeak ? 'bg-[#0F4C2F]' : 'bg-[#22A466]/80' }}"
                         style="height: {{ $heightPx }}px;"></div>
                    <span class="text-[10px] font-bold text-[#6B7280]">{{ $jam }}</span>
                </div>
            @empty
                <p class="text-xs text-[#6B7280]">Data suhu belum tersedia.</p>
            @endforelse
        </div>
    </div>

    <!-- Lokasi Detail Card -->
    <div class="xl:col-span-6 bg-white border border-[#EAECEB] rounded-2xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#111827]">Detail Lokasi Pemantauan</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase">API BMKG</span>
        </div>

        <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="rounded-xl bg-[#F7F8F7] border border-[#EAECEB] p-3.5">
                <p class="text-[10px] font-bold uppercase text-[#9CA3AF]">Desa / Kelurahan</p>
                <p class="font-bold text-[#111827] mt-1">{{ $lokasi['desa'] }}</p>
            </div>
            <div class="rounded-xl bg-[#F7F8F7] border border-[#EAECEB] p-3.5">
                <p class="text-[10px] font-bold uppercase text-[#9CA3AF]">Kecamatan</p>
                <p class="font-bold text-[#111827] mt-1">{{ $lokasi['kecamatan'] }}</p>
            </div>
            <div class="rounded-xl bg-[#F7F8F7] border border-[#EAECEB] p-3.5">
                <p class="text-[10px] font-bold uppercase text-[#9CA3AF]">Kota / Kabupaten</p>
                <p class="font-bold text-[#111827] mt-1">{{ $lokasi['kotkab'] }}</p>
            </div>
            <div class="rounded-xl bg-[#F7F8F7] border border-[#EAECEB] p-3.5">
                <p class="text-[10px] font-bold uppercase text-[#9CA3AF]">Provinsi</p>
                <p class="font-bold text-[#111827] mt-1">{{ $lokasi['provinsi'] }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Jadwal Prakiraan Cuaca Table -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-bold text-[#111827]">
            Jadwal Prakiraan Cuaca (<span id="cuaca-count">{{ count($prakiraan) }}</span> Periode)
        </h2>
        <span id="active-weather-badge" class="hidden px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase"></span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EAECEB] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3 px-3">Waktu (WIB)</th>
                    <th class="py-3 px-3">Cuaca</th>
                    <th class="py-3 px-3">Suhu (°C)</th>
                    <th class="py-3 px-3">Kelembapan (%)</th>
                    <th class="py-3 px-3 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="text-xs sm:text-[13px] divide-y divide-[#F1F3F2]">
                @forelse ($prakiraan as $item)
                    @php
                        $desc = $item['weather_desc'] ?? '-';
                        $isRain = str_contains(strtolower($desc), 'hujan') || str_contains(strtolower($desc), 'petir');
                        $waktu = \Carbon\Carbon::parse($item['datetime'])->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';
                    @endphp
                    <tr class="cuaca-row hover:bg-[#F8FAF9] transition"
                        data-category="{{ $isRain ? 'hujan' : 'cerah' }}"
                        data-search="{{ strtolower($waktu . ' ' . $desc) }}">
                        <td class="py-3.5 px-3 font-bold text-[#111827] whitespace-nowrap">{{ $waktu }}</td>
                        <td class="py-3.5 px-3 text-[#4B5563] font-medium">{{ $desc }}</td>
                        <td class="py-3.5 px-3 font-extrabold text-[#115E3B]">{{ $item['t'] }}°C</td>
                        <td class="py-3.5 px-3 text-[#6B7280]">{{ $item['hu'] ?? '-' }}%</td>
                        <td class="py-3.5 px-3 text-right">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $isRain ? 'bg-amber-100 text-amber-800' : 'bg-[#E7F3EC] text-[#115E3B]' }}">
                                {{ $isRain ? 'Siaga Hujan' : 'Kondusif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#6B7280] text-sm">
                            Belum ada data prakiraan cuaca.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="empty-cuaca-state" class="hidden py-8 text-center text-xs text-[#6B7280]">
        Tidak ada jadwal cuaca yang sesuai.
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const globalSearch = document.getElementById('global-search-input');
        const weatherBtns = document.querySelectorAll('.weather-kpi');
        const resetBtn = document.getElementById('reset-cuaca-btn');
        const countEl = document.getElementById('cuaca-count');
        const badgeEl = document.getElementById('active-weather-badge');
        const emptyEl = document.getElementById('empty-cuaca-state');
        let activeCategory = 'all';

        function applyFilter() {
            const q = (globalSearch?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.cuaca-row');
            let visible = 0;

            rows.forEach(row => {
                const cat = row.dataset.category || '';
                const text = row.dataset.search || '';
                const show = (activeCategory === 'all' || cat === activeCategory) && (!q || text.includes(q));
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (countEl) countEl.textContent = visible;
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0 || rows.length === 0);
            if (badgeEl) {
                if (activeCategory === 'all') {
                    badgeEl.classList.add('hidden');
                } else {
                    badgeEl.textContent = activeCategory;
                    badgeEl.classList.remove('hidden');
                }
            }
        }

        globalSearch?.addEventListener('input', applyFilter);

        weatherBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeCategory = btn.dataset.weather;
                applyFilter();
            });
        });

        resetBtn?.addEventListener('click', () => {
            if (globalSearch) globalSearch.value = '';
            activeCategory = 'all';
            applyFilter();
        });
    })();
</script>
@endpush
