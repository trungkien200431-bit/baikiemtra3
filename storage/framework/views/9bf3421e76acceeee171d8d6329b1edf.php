<?php $__env->startSection('content'); ?>
    <section class="box">
        <p><a href="<?php echo e(route('students.index')); ?>">Ve trang chinh</a></p>

        <h2>Sinh vien theo lop <?php echo e($classroom->class_name); ?></h2>
        <p>
            Danh sach nay dang duoc lay qua <code>StudentRepository::studentsByClass($classId)</code>.
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sinh vien</th>
                    <th>Trang thai</th>
                    <th>So mon</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($student->id); ?></td>
                        <td><a href="<?php echo e(route('students.show', $student->id)); ?>"><?php echo e($student->student_name); ?></a></td>
                        <td><?php echo e($student->is_active ? 'Active' : 'Inactive'); ?></td>
                        <td><?php echo e($student->subjects->count()); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ADMIN\Documents\chuyen_de_1\kt_giua_ky\bai_kt_3\resources\views/students/by-class.blade.php ENDPATH**/ ?>