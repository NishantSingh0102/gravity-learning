

<?php $__env->startPush('title'); ?>
    <title>Student Add Course</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Add New Student Course</h4>

            <form action="<?php echo e(url('admin/add-student-course')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>              
                <div class="row mt-3">
                    <?php if(session('msg')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('msg')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Chapter Title</label>
                        <input type="text" value="<?php echo e(old('chapter_title')); ?>" class="form-control" name="chapter_title">
                        <?php $__errorArgs = ['chapter_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                     <div class="col-md-6 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id">
                        <option selected>Select The Course</option>
                            <?php if($courses -> count() > 0): ?>
                             <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($course -> c_id); ?>"><?php echo e($course -> c_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer</label>
                        <select class="form-select" name="c_trainer_name" required>
                            <option selected disabled>Select The Trainer</option>
                            <?php $__currentLoopData = $trainer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($t->t_name); ?>" <?php echo e(old('c_trainer_name') == $t->t_name ? 'selected' : ''); ?>>
                                    <?php echo e($t->t_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="c_description" rows="4"><?php echo e(old('c_description')); ?></textarea>
                        <?php $__errorArgs = ['c_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Course Video</label>
                        <input type="file" value="<?php echo e(old('c_file')); ?>" class="form-control" name="c_file">
                        <?php $__errorArgs = ['c_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Add Course
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/add-student-course.blade.php ENDPATH**/ ?>