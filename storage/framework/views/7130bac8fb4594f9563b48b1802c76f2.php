<!-- Student-enroll login -->


<?php $__env->startPush('title'); ?>
<title>Login</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    <?php if(session('msg')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('msg')); ?>

                    </div>
                    <?php endif; ?>
                    <div class="col-lg-6">
                        <img src="<?php echo e(asset('assets/student/student.png')); ?>" class="img-fluid">
                    </div>

                    <div class="col-lg-6 mt-5 p-5">
                        <form method="POST" action="<?php echo e(url('login-user')); ?>">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" required>
                                 <?php $__errorArgs = ['phone'];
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

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                                 <?php $__errorArgs = ['password'];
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

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                                        Login
                                    </button>
                                </div>
                                <div class="col-6">
                                    <a href="<?php echo e(url('/')); ?>" class="btn btn-secondary w-100 btn-lg">
                                        Back
                                    </a>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                Don't Have Account ?
                                <a href="<?php echo e(url('user/register')); ?>">Register</a>
                            </div>


                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/login.blade.php ENDPATH**/ ?>