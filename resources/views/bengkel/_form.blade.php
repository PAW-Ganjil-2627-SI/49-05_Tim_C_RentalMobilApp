@php
    $isEdit = isset($bengkel);
    $initialNama = old('nama_bengkel', $isEdit ? $bengkel->nama_bengkel : '');
    $initialAlamat = old('alamat', $isEdit ? $bengkel->alamat : '');
    $initialTelp = old('no_telp', $isEdit ? $bengkel->no_telp : '');
    $initialLayanan = old('jenis_layanan', $isEdit ? $bengkel->jenis_layanan : '');
@endphp

<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">
            {{ $isEdit ? 'Edit Data Bengkel' : 'Tambah Bengkel Baru' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            {{ $isEdit ? 'Perbarui informasi bengkel mitra secara langsung.' : 'Lengkapi data untuk mendaftarkan bengkel mitra baru.' }}
        </p>
    </div>

    <a href="{{ route('bengkel.index') }}"
       class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
        &larr; Kembali ke Dashboard
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

    <!-- Form Card -->
    <section class="xl:col-span-8 bg-white border border-[#EAECEB] rounded-2xl p-6">
        <form action="{{ $action }}" method="POST" class="space-y-4" id="bengkel-form">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_bengkel" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Nama Bengkel <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="nama_bengkel"
                           id="nama_bengkel"
                           value="{{ $initialNama }}"
                           placeholder="Contoh: Bengkel Jaya Abadi"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('nama_bengkel') border-rose-500 @enderror"
                           required>
                    @error('nama_bengkel')
                        <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_telp" class="block text-xs font-bold text-[#374151] mb-1.5">
                        No. Telepon <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="no_telp"
                           id="no_telp"
                           value="{{ $initialTelp }}"
                           placeholder="Contoh: 081234567890"
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('no_telp') border-rose-500 @enderror"
                           required>
                    @error('no_telp')
                        <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="jenis_layanan" class="block text-xs font-bold text-[#374151] mb-1.5">
                    Jenis Layanan <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       name="jenis_layanan"
                       id="jenis_layanan"
                       value="{{ $initialLayanan }}"
                       placeholder="Contoh: Servis, Ganti Oli, dll."
                       class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('jenis_layanan') border-rose-500 @enderror"
                       required>
                @error('jenis_layanan')
                    <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="block text-xs font-bold text-[#374151] mb-1.5">
                    Alamat Lengkap <span class="text-rose-500">*</span>
                </label>
                <textarea name="alamat"
                          id="alamat"
                          rows="3"
                          placeholder="Masukkan alamat lokasi bengkel..."
                          class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition @error('alamat') border-rose-500 @enderror"
                          required>{{ $initialAlamat }}</textarea>
                @error('alamat')
                    <p class="text-rose-600 text-xs font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-4 border-t border-[#EAECEB]">
                @if($isEdit)
                    <a href="{{ route('bengkel.index') }}"
                       class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
                        Batal
                    </a>
                @else
                    <button type="reset"
                            class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition cursor-pointer">
                        Reset
                    </button>
                @endif

                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    {{ $isEdit ? 'Perbarui Data' : 'Simpan Data' }}
                </button>
            </div>
        </form>
    </section>

    <!-- Live Preview Card (Donezo dark green gradient + white preview card) -->
    <aside class="xl:col-span-4 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-[#072417] via-[#0F4C2F] to-[#136841] p-5 text-white relative overflow-hidden">
            <svg class="absolute inset-0 w-full h-full opacity-20 pointer-events-none" viewBox="0 0 240 180" fill="none">
                <path d="M-20 120 Q60 70 140 110 T260 90" stroke="#4ADE80" stroke-width="18"/>
            </svg>

            <div class="relative z-10">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-white/75 mb-3">Pratinjau Mitra</p>

                <div class="bg-white text-[#111827] rounded-xl p-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <span id="preview-initials"
                              class="w-10 h-10 rounded-full bg-[#E7F3EC] text-[#115E3B] flex items-center justify-center font-extrabold text-xs shrink-0">
                            {{ $initialNama ? strtoupper(substr($initialNama, 0, 2)) : 'BM' }}
                        </span>
                        <div class="min-w-0">
                            <h3 id="preview-nama" class="text-sm font-bold truncate">
                                {{ $initialNama ?: 'Nama Bengkel Mitra' }}
                            </h3>
                            <p id="preview-telp" class="text-xs text-[#6B7280]">
                                {{ $initialTelp ?: '08xxxxxxxxxx' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <span id="preview-layanan" class="inline-block px-2.5 py-1 rounded-full bg-[#E7F3EC] text-[#115E3B] text-[10px] font-bold">
                            {{ $initialLayanan ?: 'Servis, Ganti Oli, dll.' }}
                        </span>
                    </div>

                    <p id="preview-alamat" class="text-xs text-[#6B7280] leading-relaxed border-t border-[#F1F3F2] pt-2.5">
                        {{ $initialAlamat ?: 'Alamat lengkap lokasi bengkel akan muncul di sini.' }}
                    </p>
                </div>
            </div>
        </div>
    </aside>

</div>

@push('scripts')
<script>
    (function () {
        const namaInput = document.getElementById('nama_bengkel');
        const telpInput = document.getElementById('no_telp');
        const layananInput = document.getElementById('jenis_layanan');
        const alamatInput = document.getElementById('alamat');

        const pInitials = document.getElementById('preview-initials');
        const pNama = document.getElementById('preview-nama');
        const pTelp = document.getElementById('preview-telp');
        const pLayanan = document.getElementById('preview-layanan');
        const pAlamat = document.getElementById('preview-alamat');

        function syncPreview() {
            const namaVal = (namaInput?.value || '').trim();
            if (pNama) pNama.textContent = namaVal || 'Nama Bengkel Mitra';
            if (pInitials) pInitials.textContent = namaVal ? namaVal.substring(0, 2).toUpperCase() : 'BM';
            if (pTelp) pTelp.textContent = (telpInput?.value || '').trim() || '08xxxxxxxxxx';
            if (pLayanan) pLayanan.textContent = (layananInput?.value || '').trim() || 'Servis, Ganti Oli, dll.';
            if (pAlamat) pAlamat.textContent = (alamatInput?.value || '').trim() || 'Alamat lengkap lokasi bengkel akan muncul di sini.';
        }

        [namaInput, telpInput, layananInput, alamatInput].forEach(el => el?.addEventListener('input', syncPreview));
        document.getElementById('bengkel-form')?.addEventListener('reset', () => setTimeout(syncPreview, 10));
    })();
</script>
@endpush
