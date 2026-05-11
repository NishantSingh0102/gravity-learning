
<?php $__env->startPush('title'); ?>
<title>About</title>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

<!-- HERO -->
<section class="py-5" style="background:linear-gradient(135deg,#eef2ff,#f9fbff);">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h1 class="fw-bold display-5">
                    About <span class="text-primary">Our Learning Platform</span>
                </h1>

                <p class="text-muted mt-3">
                    We provide industry-ready courses designed by experts to help students
                    upgrade their skills and grow their careers in today’s competitive world.
                </p>

                <a href="<?php echo e(url('user/course')); ?>" class="btn btn-primary mt-3">
                    Explore Courses
                </a>
            </div>

            <div class="col-md-6 text-center">
                <img src="<?php echo e(asset('assets/user/about.jpg')); ?>" 
                class="img-fluid rounded-3 shadow" 
                style="max-height:350px; object-fit:cover;">
            </div>

        </div>
    </div>
</section>
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image LEFT -->
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="<?php echo e(asset('assets/trainer/trainer.jpg')); ?>"
                class="img-fluid rounded-3 shadow w-100"
                style="height:350px; object-fit:cover;">
            </div>

            <!-- Text RIGHT -->
            <div class="col-md-6 ps-md-5">
                <h3 class="fw-bold mb-3">
                    Our <span class="text-primary">Mission</span>
                </h3>

                <p class="text-muted mb-2">
                  Our mission is to empower students with practical,
                  industry-focused education that bridges the gap between 
                  academic knowledge and real-world skills. We strive to create a learning environment that encourages 
                  innovation, creativity, and continuous improvement. Through expert-designed courses and real-time projects,
                  learners gain the confidence to apply their knowledge effectively. Our goal is to prepare individuals to
                  meet the evolving demands of today’s dynamic and competitive job market.
                </p>

                <p class="text-muted">
                  We focus on hands-on learning experiences that help students develop job-ready skills and industry expertise.
                  Our platform supports learners in building strong professional careers and achieving long-term success.
                </p>
            </div>

        </div>
    </div>
</section>


    <!-- MODERN WHY CHOOSE US -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="fw-bold mb-4">Why Choose Us</h3>
            <div class="row justify-content-center g-4">

                <!-- Feature Card 1 -->
                <?php $__currentLoopData = $chooses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choose): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                    <div class="card p-4 shadow-sm h-100 feature-card text-center">
                        <div class="feature-img-wrapper">
                            <img src="<?php echo e(asset('storage/'.$choose->c_image)); ?>" alt="Certified Trainers" class="feature-img rounded">
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo e($choose->c_title); ?></h5>
                        <p class="text-muted"><?php echo e($choose->c_description); ?>.</p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>


<!-- TEAM -->
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="fw-bold text-center mb-5">Meet Our Trainers</h3>

        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <img src="<?php echo e(asset('assets/user/user.png')); ?>" 
                    class="rounded-circle mx-auto mb-3"
                    style="width:120px; height:120px; object-fit:cover;">
                    <h6 class="fw-bold">Rahul Sharma</h6>
                    <p class="text-muted small">UI/UX Designer</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <img src="<?php echo e(asset('assets/user/user1.png')); ?>" 
                    class="rounded-circle mx-auto mb-3"
                    style="width:120px; height:120px; object-fit:cover;">
                    <h6 class="fw-bold">Amit Patel</h6>
                    <p class="text-muted small">Web Developer</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <img src="<?php echo e(asset('assets/user/user2.png')); ?>" 
                    class="rounded-circle mx-auto mb-3"
                    style="width:120px; height:120px; object-fit:cover;">
                    <h6 class="fw-bold">Satyam Mehta</h6>
                    <p class="text-muted small">Digital Marketer</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <img src="<?php echo e(asset('assets/user/user3.jpg')); ?>" 
                    class="rounded-circle mx-auto mb-3"
                    style="width:120px; height:120px; object-fit:cover;">
                    <h6 class="fw-bold">Dev Shah</h6>
                    <p class="text-muted small">Graphic Designer</p>
                </div>
            </div>

        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/about.blade.php ENDPATH**/ ?>