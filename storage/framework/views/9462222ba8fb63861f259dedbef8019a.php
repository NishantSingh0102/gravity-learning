
<?php $__env->startPush('title'); ?>
<title>Admin - Login</title>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>


<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                
                    <div class="col-lg-6">
                        <div>
                            <img src="<?php echo e(asset('assets/admin/login.jpg')); ?>" class="rounded-7 img-fluid">
                        </div>
                    </div>

                    <div class="col-lg-6 mt-5 p-5">
                        <?php $__sessionArgs = ['msg'];
if (session()->has($__sessionArgs[0])) :
if (isset($value)) { $__sessionPrevious[] = $value; }
$value = session()->get($__sessionArgs[0]); ?>
                            <div class="alert alert-danger"><?php echo e(session('msg')); ?></div>
                        <?php unset($value);
if (isset($__sessionPrevious) && !empty($__sessionPrevious)) { $value = array_pop($__sessionPrevious); }
if (isset($__sessionPrevious) && empty($__sessionPrevious)) { unset($__sessionPrevious); }
endif;
unset($__sessionArgs); ?>
                        <div> 
                            <form method="POST" action="<?php echo e(url('/admin/login')); ?>">
                            <?php echo csrf_field(); ?>

                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="admin">
                            </div>

                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="******">
                            </div>

                            <button type="submit" class="btn btn-primary text-light form-control form-control-lg">
                            Login
                            </button>

                            </form>                      
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('student.layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/login.blade.php ENDPATH**/ ?>