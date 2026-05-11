<?php use Illuminate\Support\Facades\Auth; ?>

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(url('/')); ?>">EduZone</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/')); ?>">Home</a></li>

                <?php if(Auth::check()): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('user/course')); ?>">Courses</a></li>
                <?php endif; ?>

                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('user/about')); ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('user/contact')); ?>">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/user/chat')); ?>">AI Chat</a></li>
                
            </ul>
            

            
            <!-- Right buttons -->
            <?php if(Auth::check()): ?>
                <a href="<?php echo e(url('/student')); ?>" target="_blank" class="btn btn-outline-primary me-2">Student</a>
                <form action="<?php echo e(route('user.logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            <?php else: ?>
                 <a href="<?php echo e(url('/student-login')); ?>" target="_blank" class="btn btn-outline-primary me-2"> Student</a>
                <a href="<?php echo e(url('user/login')); ?>" class="btn btn-outline-primary me-2">Login</a>
                <a href="<?php echo e(url('user/register')); ?>" class="btn btn-primary">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/includes/navbar.blade.php ENDPATH**/ ?>