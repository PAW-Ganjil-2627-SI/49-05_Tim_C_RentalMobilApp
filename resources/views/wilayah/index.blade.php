<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cakupan Wilayah Mitra - Bengkel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Cakupan Wilayah Mitra Bengkel</h1>
                <p class="text-muted mb-0">Data Provinsi Indonesia (Sumber: API Publik Emsifa) — Total: <strong>{{ $totalProvinsi }} Provinsi</strong></p>
            </div>
            <a href="{{ url('/bengkel') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Data Bengkel</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th style="width: 150px;">Kode Provinsi</th>
                            <th>Nama Provinsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($provinsi as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $item['id'] }}</span></td>
                                <td>{{ $item['name'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>