
<?php $__env->startPush('title'); ?>
<title>Course</title>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>


      <section class="py-5" style="background:#f9fbff;">
        <div class="container">
            <h3 class="fw-bold text-center mb-5">ALL Courses</h3>
             
            <div class="row">
                <!-- 1 -->
               <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-4">
                    
                    <div class="card course-card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="<?php echo e(asset('storage/'.$course->c_image)); ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2"> ₹ <?php echo e($course -> c_price); ?> </span>
                        </div>
    
                        <div class="card-body">
                            <h5 class="fw-bold mb-1"><?php echo e($course -> c_name); ?></h5>
                            <p class="text-muted small mb-2">Trainer : <?php echo e($course -> c_t_name); ?></p>
                            <p class="text-muted small">Duration : <?php echo e($course -> c_duration); ?></p>
                            <div class="mb-2 text-warning">★ ★ ★ ☆ ☆</div>
                            <a href="<?php echo e(route('user.detail', $course->c_id)); ?>" class="btn btn-primary btn-sm w-100">View Course</a>
                        </div>
                    </div>
                </div> 
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
      </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/course.blade.php ENDPATH**/ ?>