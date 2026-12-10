@extends('layouts.app')

@section('title', 'Prakiraan Cuaca')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Prakiraan Cuaca</h1>
        <p class="text-gray-500">
            {{ $lokasi['desa'] }}, {{ $lokasi['kecamatan'] }}, {{ $lokasi['kotkab'] }}, {{ $lokasi['provinsi'] }}
        </p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">Waktu</th>
                    <th class="px-4 py-3 font-semibold">Suhu (°C)</th>
                    <th class="px-4 py-3 font-semibold">Cuaca</th>
                    <th class="px-4 py-3 font-semibold">Kelembapan (%)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($prakiraan as $item)
                <tr>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item['datetime'])->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                    <td class="px-4 py-3">{{ $item['t'] }}</td>
                    <td class="px-4 py-3">{{ $item['weather_desc'] ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $item['hu'] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection