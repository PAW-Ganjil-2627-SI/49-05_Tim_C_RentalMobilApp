@extends('layouts.app')

@section('title', 'Cuaca')

@section('content')
<div class="container konten">
    <h1>Prakiraan Cuaca</h1>
    <p>{{ $lokasi['desa'] }}, {{ $lokasi['kecamatan'] }}, {{ $lokasi['kotkab'] }}, {{ $lokasi['provinsi'] }}</p>

    <table class="table table-bordered table-striped">
        <tr>
            <th>Waktu</th>
            <th>Suhu (°C)</th>
            <th>Cuaca</th>
            <th>Kelembapan (%)</th>
        </tr>
        @foreach ($prakiraan as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item['datetime'])->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                <td>{{ $item['t'] }}</td>
                <td>{{ $item['weather_desc'] ?? '-' }}</td>
                <td>{{ $item['hu'] ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection