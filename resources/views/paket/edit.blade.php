@extends('layouts.app')

@section('title', 'Edit Paket Rental')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-xl font-bold text-[#111827] mb-5">Edit Paket Rental</h1>

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 text-red-700 text-[13px] font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('paket.update', $paket) }}" method="POST" class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="jenis_paket" class="block text-[13px] font-medium text-[#111827] mb-1.5">Jenis Paket</label>
            <select id="jenis_paket" name="jenis_paket" required @cannot('ubahJenis', $paket) disabled @endcannot
                    class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-[13px] text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B]/30 focus:border-[#115E3B] disabled:bg-gray-100 disabled:text-[#9CA3AF] disabled:cursor-not-allowed">
                <option value="Lepas Kunci" @selected(old('jenis_paket', $paket->jenis_paket) == 'Lepas Kunci')>Lepas Kunci</option>
                <option value="All-in" @selected(old('jenis_paket', $paket->jenis_paket) == 'All-in')>All-in</option>
                <option value="Luar Kota" @selected(old('jenis_paket', $paket->jenis_paket) == 'Luar Kota')>Luar Kota</option>
            </select>
            @cannot('ubahJenis', $paket)
                <input type="hidden" name="jenis_paket" value="{{ $paket->jenis_paket }}">
            @endcannot
        </div>

        <div>
            <label for="durasi" class="block text-[13px] font-medium text-[#111827] mb-1.5">Durasi (hari)</label>
            <input type="number" id="durasi" name="durasi" value="{{ old('durasi', $paket->durasi) }}" required
                   class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-[13px] text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B]/30 focus:border-[#115E3B]">
        </div>

        <div>
            <label for="ketentuan" class="block text-[13px] font-medium text-[#111827] mb-1.5">Ketentuan</label>
            <textarea id="ketentuan" name="ketentuan" rows="4" required
                      class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-[13px] text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#115E3B]/30 focus:border-[#115E3B]">{{ old('ketentuan', $paket->ketentuan) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
            <a href="{{ route('paket.index') }}"
               class="px-4 py-2.5 rounded-xl text-[13px] font-medium text-[#6B7280] hover:text-[#111827] hover:bg-gray-100">Batal</a>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-[#115E3B] text-white text-[13px] font-semibold hover:bg-[#0d4a2f]">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection