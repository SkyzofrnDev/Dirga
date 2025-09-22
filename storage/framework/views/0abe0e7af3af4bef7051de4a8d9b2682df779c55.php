<?php $__env->startSection('content'); ?>
<center>
    <form action="/nilai-raport/update/<?php echo e($nilai->id); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <h3 style="color: red"><?php echo e(session('error')); ?></h3>
    <table>
        <tr class="position">
            <td><label for="">Nama Walas</label></td>
            <td><label for=""><?php echo e($walas->nama_walas); ?></label></td>
        </tr>
        <tr class="position">
            <td><label for="">Nama Siswa</label></td>
            <td>
                <input type="text" value="<?php echo e($siswa->id); ?>" name="siswa_id" hidden id="">
                <input type="text" value="<?php echo e($siswa->nama_siswa); ?>" readonly>
            </td>
        </tr>
        <tr class="position">
            <td><label for="">Matematika</label></td>
            <td><input type="number" max="100" name="matematika" value="<?php echo e($nilai->matematika); ?>"></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Indonesia</label></td>
            <td><input type="number" name="indonesia" id="" value="<?php echo e($nilai->indonesia); ?>"></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Inggris</label></td>
            <td><input type="number" name="inggris" id="" value="<?php echo e($nilai->inggris); ?>"></td>
        </tr>
        <tr class="position">
            <td><label for="">Kejuruan</label></td>
            <td><input type="number" name="kejuruan" id="" value="<?php echo e($nilai->kejuruan); ?>"></td>
        </tr>
        <tr class="position">
            <td><label for="">Pilihan</label></td>
            <td><input type="number" name="pilihan" id="" value="<?php echo e($nilai->pilihan); ?>"></td>
        </tr>

    </table>
    <button type="submit">Simpan</button>
</form>
</center>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Dirga\Documents\LSP\lsp-eraport_IKHFAN_PRASETYO_WIBOWO\resources\views/nilai/edit.blade.php ENDPATH**/ ?>