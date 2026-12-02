@extends('layouts.app')

@section('title', 'Daftar Paket Rental')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Paket Rental</h1>
            <p class="text-gray-500">Pilihan paket sewa beserta durasi dan ketentuannya.</p>
        </div>

        @can('tambah-paket')
            <a href="{{ route('paket.create') }}"
               class="rounded-full bg-emerald-800 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-900">
                + Tambah Paket
            </a>
        @endcan
    </div>


  

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">Jenis Paket</th>
                    <th class="px-4 py-3 font-semibold">Durasi</th>
                    <th class="px-4 py-3 font-semibold">Ketentuan</th>
                    @auth
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    @endauth
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($paket as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->jenis_paket }}</td>
                        <td class="px-4 py-3">{{ $item->durasi }} hari</td>
                        <td class="px-4 py-3">{{ $item->ketentuan }}</td>
                        @auth
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @can('update', $item)
                                        <a href="{{ route('paket.edit', $item) }}"
                                           class="rounded-lg bg-amber-400 px-3 py-1 text-xs font-semibold text-gray-900 hover:bg-amber-500">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $item)
                                        <form action="{{ route('paket.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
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
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                            Belum ada paket rental.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection