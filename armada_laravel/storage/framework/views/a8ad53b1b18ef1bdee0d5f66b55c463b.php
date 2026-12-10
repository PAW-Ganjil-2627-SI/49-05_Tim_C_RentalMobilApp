<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurs Mata Uang - Modul Armada Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>

<body>

    <nav class="navbar navbar-expand navbararmada shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="<?php echo e(route('kendaraan.daftar')); ?>">Armada Kendaraan</a>
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('tambah-kendaraan')): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo e(route('home')); ?>">Tambah Kendaraan</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo e(route('kendaraan.daftar')); ?>">Daftar Kendaraan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active text-white" href="<?php echo e(route('kurs.index')); ?>">Kurs Mata Uang</a>
                </li>
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn nav-link text-white">Logout
                                (<?php echo e(Auth::user()->username); ?>)</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo e(route('login')); ?>">Login</a>
                    </li>
                <?php endif; ?>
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
                <p class="mb-1"><strong>Mata Uang Dasar (Base):</strong> <?php echo e($base); ?></p>
                <p class="mb-0"><strong>Tanggal Update:</strong> <?php echo e($tanggal); ?></p>
            </div>

            <div class="table-responsive">
                <table class="my-table table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width: 10%;">No</th>
                            <th scope="col">Mata Uang Tujuan</th>
                            <th scope="col">Nilai Tukar (per 1 <?php echo e($base); ?>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $rates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mataUang => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="fw-semibold"><?php echo e($mataUang); ?></td>
                                <td><?php echo e(number_format($nilai, 2, ',', '.')); ?> <?php echo e($mataUang); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>

</html><?php /**PATH C:\xampp\htdocs\Week 2\TUBES\armada_laravel\resources\views/kurs/index.blade.php ENDPATH**/ ?>