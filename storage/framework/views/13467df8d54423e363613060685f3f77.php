
<?php $__env->startPush('title'); ?>
<title>Dashboard</title>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>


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
    <!-- <section style="background: linear-gradient(135deg,#f5f7ff,#eef1ff);">
        <div class="container py-5">
            <div class="row align-items-center">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6">
                    <h3 class="mt-4 mb-4">
                        <?php if(Auth::check()): ?>
                            Welcome, <?php echo e(Auth::user()->name); ?> 👋
                        <?php else: ?>
                            Welcome 👋
                        <?php endif; ?>
                    </h3>
                    <h1 class="fw-bold display-5">Upgrade Your Skills With<span class="text-primary">Expert Courses</span></h1>
                    <p class="text-muted mt-3">
                        Learn UI/UX, Web Development, Digital Marketing & more with real-time projects.
                    </p>
                    <a href="<?php echo e(url('user/course')); ?>" class="btn btn-primary px-4 mt-2 shadow">Explore Courses</a>
                </div>
                <div class="col-md-6 text-center ">
                    <img src="<?php echo e(asset('assets/user/hero.png')); ?>" class="rounded-3" style=" width:90%;">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section> -->

    <section style="background: linear-gradient(135deg,#f5f7ff,#eef1ff);">
        <div class="container py-5">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h3 class="mt-4 mb-4">
                        <?php if(Auth::check()): ?>
                            Welcome, <?php echo e(Auth::user()->name); ?> 👋
                        <?php else: ?>
                            Welcome 👋
                        <?php endif; ?>
                    </h3>

                    <h1 class="fw-bold display-5">
                        Upgrade Your Skills With
                        <span class="text-primary">Expert Courses</span>
                    </h1>

                    <p class="text-muted mt-3">
                        Learn UI/UX, Web Development, Digital Marketing & more with real-time projects.
                    </p>

                    <a href="<?php echo e(url('user/course')); ?>" class="btn btn-primary px-4 mt-2 shadow">
                        Explore Courses
                    </a>
                </div>

                <div class="col-md-6 text-center">
                    <img src="<?php echo e(asset('assets/user/hero.png')); ?>" class="rounded-3" style="width:90%;">
                </div>

            </div>
        </div>
    </section>
    
    <section class="py-5" style="background:#f9fbff;">
        <div class="container">
            <h3 class="fw-bold text-center mb-5">Featured Courses</h3>
            <div class="row">
                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-4">
                    <div class="card course-card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="<?php echo e(asset('storage/'.$course->c_image)); ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2"> ₹ <?php echo e($course->c_price); ?> </span>
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1"><?php echo e($course->c_name); ?></h5>
                            <p class="text-muted small mb-2">Trainer : <?php echo e($course->c_t_name); ?></p>
                            <p class="text-muted small">Duration : <?php echo e($course->c_duration); ?></p>
                            <div class="mb-2 text-warning">★ ★ ★ ☆ ☆</div>
                            <a href="<?php echo e(route('user.detail', $course->c_name)); ?>" class="btn btn-primary btn-sm w-100">View Course</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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



    <!-- contact -->
   
    <section class="py-5" style="background:#f5f7ff;">
        <div class="container">

            <h2 class="text-center fw-bold mb-5">
                Get In <span class="text-primary">Touch</span>
            </h2>

            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-md-6 mb-4">
                    <h4 class="fw-bold mb-3">We’d Love To Hear From You</h4>

                    <p class="text-muted">
                        Whether you have questions about our courses, enrollment 
                        process, or need support, our team is here to assist you.
                        Feel free to reach out using the contact form and we 
                        will get back to you as soon as possible.
                    </p>

                    <p class="text-muted">
                        Your learning journey matters to us and we are committed 
                        to providing the best possible support.
                    </p>
                </div>

                <!-- RIGHT FORM -->
                <div class="col-md-6">

                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('contact.send')); ?>" 
                        method="POST" 
                        class="p-4 shadow bg-white rounded">

                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <input type="text" 
                                name="name" 
                                class="form-control" 
                                placeholder="Your Name" 
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="Your Email" 
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="text" 
                                name="phone" 
                                class="form-control" 
                                placeholder="Phone Number">
                        </div>

                        <div class="mb-3">
                            <select name="purpose" 
                                    class="form-control" 
                                    required>
                                <option value="" hidden>Reason for Contact</option>
                                <option value="Course Enquiry">Course Enquiry</option>
                                <option value="Enrollment Support">Enrollment Support</option>
                                <option value="Project Collaboration">Project Collaboration</option>
                                <option value="General Question">General Question</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <textarea name="message" 
                                    rows="4" 
                                    class="form-control" 
                                    placeholder="Your Message"
                                    required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Send Message
                        </button>

                    </form>
                </div>

            </div>

        </div>
    </section>
    
<?php $__env->stopSection(); ?>


<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/dashboard.blade.php ENDPATH**/ ?>