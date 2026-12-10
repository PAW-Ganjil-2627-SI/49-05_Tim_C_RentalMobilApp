@extends('layouts.app')

@section('title', 'Kurs Mata Uang')
@section('search-placeholder', 'Cari kode mata uang...')

@section('content')
<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Kurs Mata Uang</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Referensi nilai tukar mata uang untuk transaksi operasional armada.
        </p>
    </div>

    <div class="flex items-center gap-2.5">
        <a href="{{ url('/bengkel') }}"
           class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold transition">
            &larr; Dashboard
        </a>
    </div>
</div>

<!-- Section 1: 3 Kurs KPI Cards -->
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
    <div class="rounded-2xl bg-gradient-to-br from-[#0B3B25] via-[#115E3B] to-[#1A8453] text-white p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-white/90">Mata Uang Dasar (Base)</span>
            <span class="w-8 h-8 rounded-full bg-white text-[#111827] flex items-center justify-center text-xs font-bold">$</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2">{{ $base }}</div>
        <span class="text-[11px] text-white/80">Basis konversi nilai tukar</span>
    </div>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Tanggal Update</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#128197;</span>
        </div>
        <div class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111827] mb-2">{{ $tanggal }}</div>
        <span class="px-2 py-0.5 rounded bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">API Frankfurter</span>
    </div>

    <div class="rounded-2xl bg-white border border-[#EAECEB] p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-[#111827]">Mata Uang Tersedia</span>
            <span class="w-8 h-8 rounded-full border border-[#EAECEB] text-[#111827] flex items-center justify-center text-xs font-bold">&#8599;</span>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111827] mb-2">{{ count($rates) }}</div>
        <span class="text-[11px] text-[#6B7280]">Mata uang tujuan aktif</span>
    </div>
</section>

<!-- Section 2: Kurs Table -->
<section class="bg-white border border-[#EAECEB] rounded-2xl p-5 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111827]">Daftar Nilai Tukar</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-bold">
                    <span id="kurs-visible-count">{{ count($rates) }}</span> mata uang
                </span>
            </div>
            <p class="text-xs text-[#6B7280] mt-0.5">
                Nilai konversi per 1 {{ $base }} berdasarkan pembaruan terakhir.
            </p>
        </div>

        <input type="text"
               id="mobile-search-kurs"
               placeholder="Cari kode mata uang..."
               class="sm:hidden px-3.5 py-2 rounded-full bg-[#F7F8F7] border border-[#E5E7EB] text-xs w-44 focus:outline-none">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-y border-[#F1F3F2] text-[10px] font-bold uppercase tracking-[0.08em] text-[#9CA3AF]">
                    <th class="py-3.5 px-3 w-14">NO</th>
                    <th class="py-3.5 px-3">MATA UANG TUJUAN</th>
                    <th class="py-3.5 px-3 text-right">NILAI TUKAR (PER 1 {{ $base }})</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F3F2] text-xs sm:text-[13px]" id="kurs-table-body">
                @forelse ($rates as $mataUang => $nilai)
                    <tr class="kurs-row hover:bg-[#F9FBFA] transition" data-code="{{ strtolower($mataUang) }}">
                        <td class="py-3.5 px-3 font-semibold text-[#6B7280]">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-3">
                            <span class="inline-flex items-center gap-2 font-bold text-[#111827]">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[11px] font-extrabold">
                                    {{ $mataUang }}
                                </span>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-right font-bold text-[#111827]">
                            {{ number_format($nilai, 2, ',', '.') }} {{ $mataUang }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-xs text-[#6B7280]">
                            Data kurs mata uang belum tersedia.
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
        const mobileSearch = document.getElementById('mobile-search-kurs');
        const rows = document.querySelectorAll('.kurs-row');
        const countEl = document.getElementById('kurs-visible-count');

        function filterKurs(query) {
            const q = (query || '').trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const code = row.dataset.code || '';
                const match = !q || code.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            if (countEl) countEl.textContent = visible;
        }

        if (globalSearch) {
            globalSearch.addEventListener('input', (e) => {
                if (mobileSearch) mobileSearch.value = e.target.value;
                filterKurs(e.target.value);
            });
        }

        if (mobileSearch) {
            mobileSearch.addEventListener('input', (e) => {
                if (globalSearch) globalSearch.value = e.target.value;
                filterKurs(e.target.value);
            });
        }
    })();
</script>
@endpush
