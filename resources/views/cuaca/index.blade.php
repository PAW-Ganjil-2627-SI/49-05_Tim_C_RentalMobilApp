<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuaca - Bengkel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .konten {
            padding: 20px;
            margin-top: 30px;
            border: 1px solid #cccccc;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container konten bg-white">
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
</body>
</html>
