

<?php $__env->startPush('title'); ?>
    <title><?php echo e($course_detail->c_name); ?> | Course Detail</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Course Header -->
<div class="container-fluid bg-light p-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-layer-group"></i> <?php echo e($course_detail->c_name); ?>

    </h1>
</div>

<!-- Course Info -->
<section class="my-5">
    <div class="container">
        <div class="row">
            <!-- Image -->
            <div class="col-lg-4">
                <img src="<?php echo e(asset('storage/' . $course_detail->c_image)); ?>" class="rounded img-fluid" alt="<?php echo e($course_detail->c_name); ?>"><br><br>
                <p><?php echo e($course_detail->c_description); ?></p>
            </div>

            <!-- Details -->
            <div class="col-lg-8">
                <h2><?php echo e($course_detail->c_name); ?></h2>
                <p><strong>Trainer:</strong> <?php echo e($course_detail->c_t_name); ?></p>
                <p><strong>Duration:</strong> <?php echo e($course_detail->c_duration); ?></p>
                <p><strong>price:</strong> <?php echo e($course_detail->c_price); ?></p>
                <p><?php echo e($course_detail->c_description); ?></p><br><br>
                <a href="<?php echo e(url('enroll-login/' . $course_detail->c_id)); ?>" class="btn btn-primary">Enroll</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background:#f9fbff;">
    <div class="container">
        <h3 class="fw-bold text-center mb-5">Popular Courses</h3>

        <div class="row">
            <?php $__currentLoopData = $popular; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3 mb-4"> <!-- 4 per row -->
                <div class="card course-card border-0 shadow-sm h-100">
                    
                    <!-- Image container -->
                    <div class="position-relative" style="overflow:hidden; height:220px;">
                        <img src="<?php echo e(asset('storage/'.$course->c_image)); ?>" 
                             class="card-img-top w-100 h-100" 
                             style="object-fit:cover;" 
                             alt="<?php echo e($course->c_name); ?>">
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2">₹ <?php echo e($course->c_price); ?></span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-1"><?php echo e($course->c_name); ?></h5>
                        <p class="text-muted small mb-2">Trainer: <?php echo e($course->c_t_name); ?></p>
                        <p class="card-text flex-grow-1"><?php echo e(Str::limit($course->c_description, 50)); ?></p>
                        <p class="text-muted small">Duration: <?php echo e($course->c_duration); ?></p>
                        <a href="<?php echo e(route('user.detail', $course->c_id)); ?>" class="btn btn-primary btn-sm w-100 mt-auto">View Course</a>
                    </div>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/detail.blade.php ENDPATH**/ ?>