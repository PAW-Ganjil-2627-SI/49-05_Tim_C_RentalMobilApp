@extends('layouts.app')

@section('title', 'Edit Data Kendaraan')

@section('content')
<!-- Page Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111827]">Edit Data Kendaraan</h1>
        <p class="text-xs sm:text-sm text-[#6B7280] mt-0.5">
            Perbarui informasi kendaraan untuk plat <span class="font-bold text-[#115E3B]">{{ $kendaraan->Nomor_Plat }}</span>.
        </p>
    </div>

    <a href="{{ route('kendaraan.daftar') }}"
       class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
        &larr; Daftar Kendaraan
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
    <section class="xl:col-span-8 bg-white border border-[#EAECEB] rounded-2xl p-6">
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kendaraan.update', $kendaraan) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1.5">Nomor Plat</label>
                    <input type="text"
                           value="{{ $kendaraan->Nomor_Plat }}"
                           disabled
                           class="w-full px-4 py-2.5 rounded-xl bg-[#EAECEB]/60 border border-[#EAECEB] text-sm font-bold text-[#6B7280] cursor-not-allowed">
                </div>

                <div>
                    <label for="Merk" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Merk Kendaraan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="Merk"
                           name="Merk"
                           value="{{ old('Merk', $kendaraan->Merk) }}"
                           required
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="Tahun_Pembuatan" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Tahun Pembuatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="Tahun_Pembuatan"
                           name="Tahun_Pembuatan"
                           value="{{ old('Tahun_Pembuatan', $kendaraan->Tahun_Pembuatan) }}"
                           required
                           class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                </div>

                <div>
                    <label for="Tipe_Transmisi" class="block text-xs font-bold text-[#374151] mb-1.5">
                        Tipe Transmisi <span class="text-rose-500">*</span>
                    </label>
                    <select id="Tipe_Transmisi"
                            name="Tipe_Transmisi"
                            required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F7F8F7] border border-[#EAECEB] text-sm font-medium text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B] focus:bg-white transition">
                        <option value="Automatic" @selected(old('Tipe_Transmisi', $kendaraan->Tipe_Transmisi) == 'Automatic')>Automatic</option>
                        <option value="Manual" @selected(old('Tipe_Transmisi', $kendaraan->Tipe_Transmisi) == 'Manual')>Manual</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <a href="{{ route('kendaraan.daftar') }}"
                   class="px-5 py-2.5 rounded-full bg-white border border-[#D1D5DB] hover:bg-[#F3F4F6] text-[#111827] text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#0F4C2F] to-[#198C56] hover:from-[#115E3B] hover:to-[#22A466] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
