<?php $__env->startSection('content'); ?>
<center>
    <form action="/nilai-raport/store" method="POST">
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
                <select name="siswa_id" id="">
                    <option value="">PILIH SISWA</option>
                    <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item->id); ?>"><?php echo e($item->nama_siswa); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
        </tr>
        <tr class="position">
            <td><label for="">Matematika</label></td>
            <td><input type="number" name="matematika" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Indonesia</label></td>
            <td><input type="number" name="indonesia" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Inggris</label></td>
            <td><input type="number" name="inggris" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Kejuruan</label></td>
            <td><input type="number" name="kejuruan" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Pilihan</label></td>
            <td><input type="number" name="pilihan" id=""></td>
        </tr>

    </table>
    <button type="submit">Simpan</button>
</form>
</center>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Dirga\Documents\LSP\lsp-eraport_IKHFAN_PRASETYO_WIBOWO\resources\views/nilai/create.blade.php ENDPATH**/ ?>