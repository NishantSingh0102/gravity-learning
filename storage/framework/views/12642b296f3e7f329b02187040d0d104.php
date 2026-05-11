

<?php $__env->startPush('title'); ?>
    <title>Edit Test</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Edit Test</h4>

            <form action="<?php echo e(url('admin/edit-test/'.$tests->t_id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Title</label>
                        <input type="text" name="t_title" value="<?php echo e($tests -> t_title); ?>" class="form-control" placeholder="Enter Test title">
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id" aria-label="Default select example">

                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($course->c_id); ?>"
                                <?php if($course->c_id == $tests->c_id): ?>
                                    selected
                                <?php endif; ?>
                                > <?php echo e($course->c_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Marks</label>
                        <input type="number" name="t_t_mark" value="<?php echo e($tests -> t_t_mark); ?>" class="form-control" placeholder="Enter marks">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="t_date" value="<?php echo e($tests -> t_date); ?>" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Link</label>
                        <input type="test" name="t_link" value="<?php echo e($tests -> t_link); ?>" class="form-control" placeholder="Enter Test Link">
                    </div>

                     <div class="col-md-6 mb-3">
                        <label class="form-label">Time Limit</label>
                        <input type="time" name="t_time" value="<?php echo e($tests -> t_time); ?>" class="form-control" placeholder="Enter Test Time">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Test Description</label>
                        <textarea class="form-control" name="t_description" rows="4"><?php echo e($tests -> t_description); ?></textarea>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Test</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/edit-test.blade.php ENDPATH**/ ?>