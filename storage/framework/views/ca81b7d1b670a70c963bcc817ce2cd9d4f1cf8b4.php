
<?php $__env->startSection('content'); ?>
<center>
    <h1> Rekap Nilai Raport <br> Kelas <?php echo e($kelas->nama_kelas); ?></h1>

    <h3 style="color: green"><?php echo e(session('success')); ?></h3>
    <h3 style="color: red"><?php echo e(session('error')); ?></h3>
    <table class="table-show">
        <tr>
            <th class="border-head">No</th>
            <th class="border-head">NIS</th>
            <th class="border-head">Nama Siswa</th>
            <th class="border-head">Matematika</th>
            <th class="border-head">B. Indonesia</th>
            <th class="border-head">B. Inggris</th>
            <th class="border-head">Kejuruan</th>
            <th class="border-head">Pilihan</th>
            <th class="border-head">Rata-Rata</th>
            <th class="border-head">Action</th>
        </tr>
        <?php $__currentLoopData = $data_nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="border-data"><?php echo e($loop->iteration); ?></td>
            <td class="border-data"><?php echo e($item->siswa->nis); ?></td>
            <td class="border-data"><?php echo e($item->siswa->nama_siswa); ?></td>
            <td class="border-data"><?php echo e($item->matematika); ?></td>
            <td class="border-data"><?php echo e($item->indonesia); ?></td>
            <td class="border-data"><?php echo e($item->inggris); ?></td>
            <td class="border-data"><?php echo e($item->kejuruan); ?></td>
            <td class="border-data"><?php echo e($item->pilihan); ?></td>
            <td class="border-data"><?php echo e($item->rata_rata); ?></td>
            <td class="border-data">
                <div class="action">
                    <a href="/nilai-raport/show/<?php echo e($item->id); ?>"><button class="index-button">View</button></a>
                    <a href="/nilai-raport/edit/<?php echo e($item->id); ?>"><button class="index-button">Edit</button></a>
                    <a href="/nilai-raport/destroy/<?php echo e($item->id); ?>"><button class="index-button">Delete</button></a>
                </div>
            </td>
        </tr>
        
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</center>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\RPL\Desktop\LSP 2024\lsp-eraport_IKHFAN_PRASETYO_WIBOWO\resources\views/nilai/index.blade.php ENDPATH**/ ?>