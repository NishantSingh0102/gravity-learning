

<?php $__env->startPush('title'); ?>
<title>Contact</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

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
<?php echo $__env->make('user.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/contact.blade.php ENDPATH**/ ?>