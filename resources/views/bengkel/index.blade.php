@extends('layouts.app')

@section('title', 'Dashboard Bengkel Mitra')
@section('search-placeholder', 'Cari bengkel, alamat, layanan, atau telepon...')

@section('content')
@php
    $total = $bengkels->count();
    $servisCount = $bengkels->filter(fn($b) => str_contains(strtolower($b->jenis_layanan), 'servis'))->count();
    $oliCount = $bengkels->filter(fn($b) => str_contains(strtolower($b->jenis_layanan), 'oli'))->count();

    $allTags = $bengkels->flatMap(function ($b) {
        return array_filter(array_map('trim', explode(',', (string) $b->jenis_layanan)));
    })->unique(fn($tag) => strtolower($tag))->sort()->values();
@endphp

<!-- Page Title & Top Actions (Donezo Header) -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Dashboard</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Kelola bengkel mitra, pantau cakupan wilayah, dan cek prakiraan cuaca secara terpisah.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        @can('manage-bengkel')
            <a href="{{ route('bengkel.create') }}"
               class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold flex items-center gap-1.5 shadow-xs transition">
                <span>+ Tambah Bengkel</span>
            </a>
        @endcan
        <button type="button" id="reset-filter-btn"
                class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition cursor-pointer">
            Reset Filter
        </button>
    </div>
</div>

<!-- Row 1: 4 Donezo KPI Stat Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <button type="button" data-quick="all"
            class="quick-kpi text-left rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm transition hover:brightness-105 cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Total Bengkel Mitra</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2">{{ $total }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-white/80">
            <span class="px-1.5 py-0.5 rounded bg-white/15 text-[10px] font-bold">Aktif</span>
            <span>Mitra terdaftar dalam sistem</span>
        </div>
    </button>

    <button type="button" data-quick="servis"
            class="quick-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Layanan Servis</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $servisCount }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Filter</span>
            <span>Bengkel servis rutin</span>
        </div>
    </button>

    <button type="button" data-quick="oli"
            class="quick-kpi text-left rounded-2xl bg-white border border-[#EAECEB] hover:border-[#115E3B]/40 p-5 transition cursor-pointer">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Ganti Oli</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $oliCount }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">Filter</span>
            <span>Perawatan oli & mesin</span>
        </div>
    </button>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Kategori Layanan</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $allTags->count() }}</div>
        <div class="flex items-center gap-1.5 text-[11px] text-[#6B7280]">
            <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">{{ $allTags->count() }} tag</span>
            <span>Jenis layanan tersedia</span>
        </div>
    </div>
</section>

<!-- Row 2: Analytics + TWO SEPARATE FEATURE SECTIONS (Cuaca & Wilayah) -->
<section class="grid grid-cols-1 xl:grid-cols-12 gap-4 mb-5">

    <!-- Analytics Capsule Chart -->
    <div class="xl:col-span-5 bg-white border border-[#EAECEB] rounded-2xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#111827]">Statistik Layanan</h2>
            <span class="text-[11px] font-semibold text-[#6B7280]">Distribusi Mingguan</span>
        </div>

        <div class="flex items-end justify-between gap-2.5 h-36 pt-4 px-1">
            @php
                $bars = [
                    ['label' => 'S', 'h' => 'h-20', 'active' => false],
                    ['label' => 'M', 'h' => 'h-24', 'active' => true, 'color' => 'bg-[#22A466]'],
                    ['label' => 'T', 'h' => 'h-20', 'active' => true, 'color' => 'bg-[#4ADE80]', 'badge' => $total . ' Mitra'],
                    ['label' => 'W', 'h' => 'h-28', 'active' => true, 'color' => 'bg-[#0F4C2F]'],
                    ['label' => 'T', 'h' => 'h-24', 'active' => false],
                    ['label' => 'F', 'h' => 'h-16', 'active' => false],
                    ['label' => 'S', 'h' => 'h-20', 'active' => false],
                ];
            @endphp
            @foreach ($bars as $bar)
                <div class="flex-1 flex flex-col items-center gap-2 relative">
                    @if(isset($bar['badge']))
                        <span class="px-1.5 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[9px] font-bold whitespace-nowrap -mt-6">
                            {{ $bar['badge'] }}
                        </span>
                    @endif
                    <div class="w-full max-w-[34px] {{ $bar['h'] }} rounded-full {{ $bar['active'] ? $bar['color'] : 'bg-striped border border-[#DCE3E0]' }}"></div>
                    <span class="text-[11px] font-bold text-[#6B7280]">{{ $bar['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SEPARATE SECTION: PRAKIRAAN CUACA (BMKG) -->
    <section id="section-cuaca" class="xl:col-span-4 bg-white border border-[#EAECEB] rounded-2xl p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-[#111827]">Prakiraan Cuaca</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold uppercase">BMKG</span>
            </div>

            <h3 class="text-lg font-extrabold text-[#115E3B] leading-snug">
                Pantau Cuaca Area Mitra
            </h3>
            <p class="text-xs text-[#6B7280] mt-1.5 leading-relaxed">
                Cek suhu, kondisi cuaca, dan kelembapan harian dari API BMKG untuk kelancaran operasional bengkel.
            </p>
        </div>

        <a href="{{ route('cuaca.index') }}"
           class="mt-5 w-full py-2.5 px-4 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold flex items-center justify-center gap-2 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
            </svg>
            <span>Buka Prakiraan Cuaca</span>
        </a>
    </section>

    <!-- SEPARATE SECTION: CAKUPAN WILAYAH (Emsifa) -->
    <section id="section-wilayah" class="xl:col-span-3 bg-white border border-[#EAECEB] rounded-2xl p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="text-sm font-bold text-[#111827]">Cakupan Wilayah</h2>
                <a href="{{ route('wilayah.index') }}"
                   class="px-3 py-1 rounded-full border border-[#D1D5DB] hover:border-[#115E3B] hover:text-[#115E3B] text-[11px] font-bold text-[#374151] transition">
                    Lihat &rarr;
                </a>
            </div>

            <ul class="space-y-2.5 text-xs">
                <li class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-[#E7F3EC] text-[#115E3B] flex items-center justify-center font-extrabold text-[10px]">SM</span>
                    <div>
                        <p class="font-bold text-[#111827]">Sumatera</p>
                        <p class="text-[10px] text-[#6B7280]">Kode Provinsi 11–21</p>
                    </div>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-extrabold text-[10px]">JB</span>
                    <div>
                        <p class="font-bold text-[#111827]">Jawa & Bali</p>
                        <p class="text-[10px] text-[#6B7280]">Kode Provinsi 31–53</p>
                    </div>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center font-extrabold text-[10px]">KT</span>
                    <div>
                        <p class="font-bold text-[#111827]">Kalimantan & Timur</p>
                        <p class="text-[10px] text-[#6B7280]">Kode Provinsi 61–94</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

</section>

<!-- Row 3: DATA BENGKEL MITRA TABLE (Matching Uploaded Reference Image Table Style) -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5 sm:p-6">
    <!-- Table Header Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111827]">Data Bengkel Mitra</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                    <span id="visible-count">{{ $total }}</span> data
                </span>
            </div>
            <p class="text-xs text-[#6B7280] mt-0.5">
                Kelola informasi mitra bengkel, kontak, alamat, dan layanan yang tersedia.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Mobile Search -->
            <input type="text"
                   id="mobile-search-bengkel"
                   placeholder="Cari bengkel..."
                   class="sm:hidden px-3.5 py-2 rounded-full bg-[#F7F8F7] border border-[#E5E7EB] text-xs w-36 focus:outline-none">

            <!-- Dropdown Filter Semua Layanan -->
            <select id="select-layanan"
                    class="px-4 py-2 rounded-full bg-white border border-[#E5E7EB] text-xs font-semibold text-[#374151] focus:outline-none focus:ring-2 focus:ring-[#115E3B]/20 cursor-pointer">
                <option value="">Semua Layanan</option>
                @foreach ($allTags as $tag)
                    <option value="{{ strtolower($tag) }}">{{ $tag }}</option>
                @endforeach
            </select>

            @can('manage-bengkel')
                <a href="{{ route('bengkel.create') }}"
                   class="px-4 py-2 rounded-full bg-[#0B3B25] hover:bg-[#115E3B] text-white text-xs font-bold transition whitespace-nowrap">
                    + Tambah Bengkel
                </a>
            @endcan
        </div>
    </div>

    <!-- Clean Mitra Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-y border-[#F1F3F2] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3.5 px-3 w-12">NO</th>
                    <th class="py-3.5 px-3 min-w-[200px]">NAMA BENGKEL</th>
                    <th class="py-3.5 px-3 min-w-[220px]">ALAMAT</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">NO. TELEPON</th>
                    <th class="py-3.5 px-3 min-w-[230px]">JENIS LAYANAN</th>
                    @can('manage-bengkel')
                        <th class="py-3.5 px-3 text-right whitespace-nowrap">AKSI</th>
                    @endcan
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F3F2] text-xs sm:text-[13px]">
                @forelse ($bengkels as $index => $b)
                    @php
                        $tags = array_filter(array_map('trim', explode(',', (string) $b->jenis_layanan)));
                    @endphp
                    <tr class="bengkel-item hover:bg-[#F8FAF9] transition align-top"
                        data-nama="{{ strtolower($b->nama_bengkel) }}"
                        data-alamat="{{ strtolower($b->alamat) }}"
                        data-layanan="{{ strtolower($b->jenis_layanan) }}"
                        data-telp="{{ strtolower($b->no_telp) }}">
                        <td class="py-4 px-3 font-semibold text-[#6B7280]">{{ $index + 1 }}</td>
                        <td class="py-4 px-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-[#F3F5F4] border border-[#EAECEB] text-[#115E3B] flex items-center justify-center font-extrabold text-xs shrink-0">
                                    {{ strtoupper(substr($b->nama_bengkel, 0, 1)) }}
                                </span>
                                <span class="font-bold text-[#111827] leading-snug">{{ $b->nama_bengkel }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-3 text-[#4B5563] leading-relaxed">
                            {{ $b->alamat }}
                        </td>
                        <td class="py-4 px-3 font-medium text-[#374151] whitespace-nowrap">
                            {{ $b->no_telp }}
                        </td>
                        <td class="py-4 px-3">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($tags as $tag)
                                    <span class="px-2.5 py-1 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-semibold">
                                        {{ $tag }}
                                    </span>
                                @empty
                                    <span class="text-[#9CA3AF]">-</span>
                                @endforelse
                            </div>
                        </td>
                        @canany(['update', 'delete'], $b)
                            <td class="py-4 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @can('update', $b)
                                        <a href="{{ route('bengkel.edit', $b) }}"
                                           class="px-3.5 py-1 rounded-full bg-white border border-[#E5E7EB] hover:border-[#115E3B] text-[#374151] hover:text-[#115E3B] text-xs font-semibold transition">
                                            Edit
                                        </a>
                                    @endcan
                                    @can('delete', $b)
                                        <form action="{{ route('bengkel.destroy', $b) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                    class="px-3.5 py-1 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endcanany
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->can('manage-bengkel') ? 6 : 5 }}" class="py-10 text-center text-sm text-[#6B7280]">
                            Belum ada data bengkel mitra.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="empty-filter-state" class="hidden py-8 text-center text-xs text-[#6B7280]">
        Tidak ada data bengkel yang cocok dengan filter pencarian.
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const globalSearch = document.getElementById('global-search-input');
        const mobileSearch = document.getElementById('mobile-search-bengkel');
        const layananSelect = document.getElementById('select-layanan');
        const kpiBtns = document.querySelectorAll('.quick-kpi');
        const resetBtn = document.getElementById('reset-filter-btn');
        const visibleCountEl = document.getElementById('visible-count');
        const emptyState = document.getElementById('empty-filter-state');

        let activeQuick = 'all';

        function applyFilters() {
            const q = ((globalSearch?.value || '') || (mobileSearch?.value || '')).trim().toLowerCase();
            const selectedTag = (layananSelect?.value || '').trim().toLowerCase();
            const items = document.querySelectorAll('.bengkel-item');
            let count = 0;

            items.forEach(item => {
                const nama = item.dataset.nama || '';
                const alamat = item.dataset.alamat || '';
                const layanan = item.dataset.layanan || '';
                const telp = item.dataset.telp || '';

                const matchQ = !q || nama.includes(q) || alamat.includes(q) || layanan.includes(q) || telp.includes(q);
                const matchSelect = !selectedTag || layanan.includes(selectedTag);
                const matchQuick = activeQuick === 'all' || layanan.includes(activeQuick);

                const show = matchQ && matchSelect && matchQuick;
                item.classList.toggle('hidden', !show);
                if (show) count++;
            });

            if (visibleCountEl) visibleCountEl.textContent = count;
            if (emptyState) emptyState.classList.toggle('hidden', count > 0 || items.length === 0);
        }

        globalSearch?.addEventListener('input', () => {
            if (mobileSearch) mobileSearch.value = globalSearch.value;
            applyFilters();
        });
        mobileSearch?.addEventListener('input', () => {
            if (globalSearch) globalSearch.value = mobileSearch.value;
            applyFilters();
        });
        layananSelect?.addEventListener('change', applyFilters);

        kpiBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeQuick = btn.dataset.quick;
                applyFilters();
            });
        });

        resetBtn?.addEventListener('click', () => {
            if (globalSearch) globalSearch.value = '';
            if (mobileSearch) mobileSearch.value = '';
            if (layananSelect) layananSelect.value = '';
            activeQuick = 'all';
            applyFilters();
        });
    })();
</script>
@endpush
