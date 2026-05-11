

<?php $__env->startPush('title'); ?>
    <title>Admin Dashboard</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4">

        <h3 class="mt-4 mb-4">Admin Dashboard 👨‍💼</h3>

        <div class="row">

            <!-- Total Students -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Students</h6>
                        <h2><?php echo e($totalStudents); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Courses</h6>
                        <h2><?php echo e($totalCourses); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Active Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Active Users</h6>
                        <h2><?php echo e($totalUser); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Completed Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Completed Courses</h6>
                        <h2>5</h2>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">

            <!-- Total Assignments -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Assignments</h6>
                        <h2><?php echo e($totalAssignments); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Total Tests -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Tests</h6>
                        <h2><?php echo e($totalTest); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Certificates Issued -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Trainer</h6>
                        <h2><?php echo e($totaltrainer); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Completion Rate -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Certificate Issued</h6>
                        <h2><?php echo e($totalcertificate); ?></h2>
                    </div>
                </div>
            </div>

        </div>


        <div class="card shadow-sm border-0 mb-4">
            
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Recent User Enrollments</span>
                <a href="<?php echo e(url('admin/user')); ?>" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($rec->name); ?></td>
                            <td><?php echo e($rec->phone); ?></td>
                            <td><?php echo e($rec->email); ?></td>
                            <td><?php echo e($rec->address); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Recent Student Enrollments -->
        <div class="card shadow-sm border-0 mb-4">
            
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Recent Student Enrollments</span>
                <a href="<?php echo e(url('admin/student')); ?>" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $recentstudent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($student->student_name); ?></td>
                            <td><?php echo e($student->course->c_name); ?></td>
                            <td><?php echo e($student->created_at); ?></td>
                            <td>
                                <?php if($student->status == 'verified'): ?>
                                <span class="badge bg-success"><?php echo e($student->status); ?></span>
                                <?php else: ?>
                                <span class="badge bg-danger"><?php echo e($student->status); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>


        <div class="card shadow-sm border-0 mb-4">

            
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Latest Courses Added</span>
                <a href="<?php echo e(url('admin/view-course')); ?>" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Course</th>
                            <th>Trainer Name</th>
                            <th>Duration</th>
                            <th>Price</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $popular; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="width:120px;"><img src="<?php echo e(asset('storage/'.$pop->c_image)); ?>" alt="<?php echo e($pop->c_name); ?>" style="width:80px; height:70px; object-fit:cover; border-radius:6px;"></td>
                            <td><?php echo e($pop->c_name); ?></td>
                            <td><?php echo e($pop->c_t_name); ?></td>
                            <td><?php echo e($pop->c_duration); ?></td>
                            <td><?php echo e($pop->c_price); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>