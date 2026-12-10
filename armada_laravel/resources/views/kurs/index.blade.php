<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurs Mata Uang - Modul Armada Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <nav class="navbar navbar-expand navbararmada shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="{{ route('kendaraan.daftar') }}">Armada Kendaraan</a>
            <ul class="navbar-nav ms-auto align-items-center">
                @can('tambah-kendaraan')
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('home') }}">Tambah Kendaraan</a>
                    </li>
                @endcan
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('kendaraan.daftar') }}">Daftar Kendaraan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active text-white" href="{{ route('kurs.index') }}">Kurs Mata Uang</a>
                </li>
                @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn nav-link text-white">Logout
                                ({{ Auth::user()->username }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <main class="container py-4">
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Informasi Kurs Mata Uang</h2>
            <p class="text-muted mb-0">Referensi nilai tukar untuk transaksi operasional armada.</p>
        </div>

        <div class="kartu">
            <div class="mb-3">
                <p class="mb-1"><strong>Mata Uang Dasar (Base):</strong> {{ $base }}</p>
                <p class="mb-0"><strong>Tanggal Update:</strong> {{ $tanggal }}</p>
            </div>

            <div class="table-responsive">
                <table class="my-table table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width: 10%;">No</th>
                            <th scope="col">Mata Uang Tujuan</th>
                            <th scope="col">Nilai Tukar (per 1 {{ $base }})</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rates as $mataUang => $nilai)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $mataUang }}</td>
                                <td>{{ number_format($nilai, 2, ',', '.') }} {{ $mataUang }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>

</html>