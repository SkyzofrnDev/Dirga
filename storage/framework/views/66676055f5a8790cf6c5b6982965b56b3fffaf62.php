<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/app.css')); ?>">
</head>
<body>

    <div class="header">
        <img src="<?php echo e(asset('assets/img/smkn1cibinong.png')); ?>" class="badge" alt="">
        <img src="<?php echo e(asset('assets/img/smkhebat.jpg')); ?>" class="banner" alt="">
    </div>

    <div class="sidebar">
        <?php if(session('role')=='Walas'): ?>
            <a href="/nilai-raport/create">Input Nilai</a>
            <a href="/nilai-raport/index">Rekap Nilai</a>
        <?php else: ?>
        <a href="/nilai-raport/show">Rekap Nilai</a>
        <?php endif; ?>
        <a href="/logout">Log Out</a>
    </div>

    <div class="container">
        <?php if(session('role') === 'Walas'): ?>
        Nilai Raport Siswa 
        <?php else: ?>
        Laporan Hasil Pembelajaran Siswa
        <?php endif; ?>
       
        <div class="greet">
            Hai, <?php echo e(session('nama')); ?>

        </div>
    </div>

    <div>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    
    <div class="footer">
        DIBUAT OLEH IKPAN PRASETYO KACAW
    </div>
</body>
</html><?php /**PATH C:\Users\RPL\Desktop\LSP 2024\lsp-eraport_IKHFAN_PRASETYO_WIBOWO\resources\views/layout/main.blade.php ENDPATH**/ ?>