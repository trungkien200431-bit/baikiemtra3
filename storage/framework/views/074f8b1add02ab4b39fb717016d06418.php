<?php $__env->startSection('content'); ?>
    <section class="box">
        <p>
            <a href="<?php echo e(route('students.index')); ?>">Ve trang chinh</a> |
            <a href="<?php echo e(route('students.by-class', $student->classroom)); ?>">Xem cung lop</a>
        </p>

        <h2>Chi tiet sinh vien #<?php echo e($student->id); ?></h2>
        <ul>
            <li>Ten sinh vien: <strong><?php echo e($student->student_name); ?></strong></li>
            <li>Lop hoc: <strong><?php echo e($student->classroom->class_name); ?></strong></li>
            <li>Trang thai: <strong><?php echo e($student->is_active ? 'Active' : 'Inactive'); ?></strong></li>
            <li>So mon da dang ky: <strong><?php echo e($student->subjects->count()); ?></strong></li>
        </ul>
    </section>

    <section class="box" style="margin-top: 1rem;">
        <h2>Danh sach mon hoc da dang ky</h2>
        <?php if($student->subjects->isEmpty()): ?>
            <p>Sinh vien nay chua dang ky mon hoc nao.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Mon hoc</th>
                        <th>Diem</th>
                        <th>Ngay dang ky</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $student->subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($subject->subject_name); ?></td>
                            <td><?php echo e($subject->pivot->score ?? 'Chua co'); ?></td>
                            <td><?php echo e(optional($subject->pivot->registered_at)->format('d/m/Y H:i')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADMIN\Documents\chuyen_de_1\kt_giua_ky\bai_kt_3\resources\views/students/show.blade.php ENDPATH**/ ?>