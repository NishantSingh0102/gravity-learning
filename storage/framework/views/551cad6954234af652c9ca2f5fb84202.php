

<?php $__env->startPush('title'); ?>
    <title>Edit Course</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Edit Course</h4>

            <form action="<?php echo e(url('admin/edit-course/'.$course->c_id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row mt-3">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="c_name" class="form-control" value="<?php echo e($course->c_name); ?>">
                        <?php $__errorArgs = ['c_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer</label>
                        <select name="c_t_name" class="form-select">
                            <?php $__currentLoopData = $trainer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t->t_name); ?>" <?php echo e($course->c_t_name == $t->t_name ? 'selected' : ''); ?>>
                            <?php echo e($t->t_name); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration</label>
                        <input type="text" name="c_duration"class="form-control" value="<?php echo e($course->c_duration); ?>">
                        <?php $__errorArgs = ['c_duration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="c_price"class="form-control" value="<?php echo e($course->c_price); ?>">
                        <?php $__errorArgs = ['c_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="c_description" class="form-control" rows="4"><?php echo e($course->c_description); ?></textarea>
                        <?php $__errorArgs = ['c_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="<?php echo e(asset('storage/'.$course->c_image)); ?>" width="120" class="mb-2 rounded shadow-sm">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Change Image</label>
                        <input type="file" name="c_image"class="form-control">
                        <?php $__errorArgs = ['c_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-danger"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Course</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/edit-course.blade.php ENDPATH**/ ?>