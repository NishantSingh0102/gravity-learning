

<?php $__env->startPush('title'); ?>
<title>Students List</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>

    <div class="container-fluid px-4">
        <div class="card p-4 mt-3">
            <div class="d-flex">
                <h4>All Students</h4>
            </div>  

             <?php $__sessionArgs = ['msg'];
if (session()->has($__sessionArgs[0])) :
if (isset($value)) { $__sessionPrevious[] = $value; }
$value = session()->get($__sessionArgs[0]); ?>
                    <div class="alert alert-success"><?php echo e(session('msg')); ?></div>
            <?php unset($value);
if (isset($__sessionPrevious) && !empty($__sessionPrevious)) { $value = array_pop($__sessionPrevious); }
if (isset($__sessionPrevious) && empty($__sessionPrevious)) { unset($__sessionPrevious); }
endif;
unset($__sessionArgs); ?>
            
            <div class="mt-3">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $student; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr>
                            <td><?php echo e($student->s_id); ?></td>
                            <td><?php echo e($student->student_name); ?></td>
                            <td><?php echo e($student->student_email); ?></td>
                            <td><?php echo e($student->course->c_name); ?></td>
                            <td>
                                <?php if($student->status == 'verified'): ?>
                                <span class="badge bg-success"><?php echo e($student->status); ?></span>
                                <?php else: ?>
                                <span class="badge bg-danger"><?php echo e($student->status); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- student detail -->
                                <a href="<?php echo e(url('admin/student-detail/'.$student->s_id)); ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-eye"></i></a>
                                <!-- verified -->
                                <a href="<?php echo e(route('student.verify',$student->s_id)); ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></a>
                                <!-- not verify -->
                                <a href="<?php echo e(route('student.unverify',$student->s_id)); ?>" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i></a>
                                
                            
                                <form action="<?php echo e(url('admin/delete-student',$student->s_id)); ?>" class="d-inline" method="post">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/student.blade.php ENDPATH**/ ?>