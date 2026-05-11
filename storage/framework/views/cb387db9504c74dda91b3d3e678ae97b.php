

<?php $__env->startPush('title'); ?>
    <title>All Courses</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Courses</h5>
                

                <a href="<?php echo e(url('admin/add-course')); ?>" class="btn btn-primary btn-sm">
                    + Add Course
                </a>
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

            <div class="card-body">

                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-bordered table-hover text-center align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Course Name</th>
                                <th>Trainer Name</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody> 

                            <?php if($courses->count() > 0): ?>
                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($course -> c_id); ?></td>

                                        <td>
                                            <img src="<?php echo e(asset('storage/'.$course->c_image)); ?>" class="course-img">
                                        </td>

                                        <td><?php echo e($course -> c_name); ?></td>
                                        <td><?php echo e($course -> c_t_name); ?></td>
                                        <td><?php echo e($course -> c_duration); ?></td>
                                        <td class="text-success fw-bold">₹ <?php echo e($course -> c_price); ?></td>

                                        <td>
                                            <a href="<?php echo e(url('admin/edit-course/'. $course->c_id)); ?>" class="btn btn-success btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="<?php echo e(url('admin/delete-course',$course->c_id)); ?>" class="d-inline" method="post">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('delete'); ?>
                                                <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-primary fw-bold">
                                            No More Data Found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                    

                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/view-course.blade.php ENDPATH**/ ?>