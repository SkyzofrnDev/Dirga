
<?php $__env->startSection('content'); ?>
<center>
    <table>
        <tr class=" position">
            <td><label for="">Nama Siswa  </label></td>
            <td><label for=""><?php echo e($siswa->nama_siswa); ?></label></td>
        </tr>
        <tr class=" position">
            <td><label for="">NIS  </label></td>
            <td><label for=""><?php echo e($siswa->nis); ?></label></td>
        </tr>
        <tr class=" position">
            <td><label for="">Kelas  </label></td>
            <td><label for=""><?php echo e($kelas->nama_kelas); ?></label></td>
        </tr>
        <tr class=" position">
            <td><label for="">Nama Walas  </label></td>
            <td><label for=""><?php echo e($walas->nama_walas); ?></label></td>
        </tr>
    </table>

    <table class="table-show">
        <tr>
            <th class="border-head">No</th>
            <th class="border-head">Mata Pelajaran</th>
            <th class="border-head">Nilai</th>
            <th class="border-head">Grade</th>
        </tr>
        <tr>
            <td class="border-data">1</td>
            <td class="border-data">Matematika</td>
            <td class="border-data"><?php echo e($data_nilai['matematika']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['matematika_grade']); ?></td>
        </tr>
        <tr>
            <td class="border-data">2</td>
            <td class="border-data">Bahasa Indonesia</td>
            <td class="border-data"><?php echo e($data_nilai['indonesia']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['indonesia_grade']); ?></td>
        </tr>
        <tr>
            <td class="border-data">3</td>
            <td class="border-data">Bahasa Inggris</td>
            <td class="border-data"><?php echo e($data_nilai['inggris']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['inggris_grade']); ?></td>
        </tr>
        <tr>
            <td class="border-data">4</td>
            <td class="border-data">Kejuruan</td>
            <td class="border-data"><?php echo e($data_nilai['kejuruan']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['kejuruan_grade']); ?></td>
        </tr>
        <tr>
            <td class="border-data">5</td>
            <td class="border-data">Pilihan</td>
            <td class="border-data"><?php echo e($data_nilai['pilihan']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['pilihan_grade']); ?></td>
        </tr>
        <tr>
             
            <td class="border-data" colspan="2">Rata Rata</td>
            <td class="border-data"><?php echo e($data_nilai['rata_rata']); ?></td>
            <td class="border-data"><?php echo e($data_nilai['rata_rata_grade']); ?></td>
        </tr>
    </table>
</center>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.mainn', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\RPL\Desktop\LSP 2024\lsp-eraport_IKHFAN_PRASETYO_WIBOWO\resources\views/nilai/showw.blade.php ENDPATH**/ ?>