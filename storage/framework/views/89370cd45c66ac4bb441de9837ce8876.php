<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link mt-4" href="<?php echo e(url('/admin')); ?>">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <a class="nav-link" href="<?php echo e(url('/admin/user')); ?>">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>
                                Users
                            </a>
                            

                            <a class="nav-link" href="<?php echo e(url('/admin/student')); ?>">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-user-graduate"></i></div>
                                Students
                            </a>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                    Course
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-course')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-course')); ?>">View</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                    Student Course
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-student-course')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-student-course')); ?>">View</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-file-lines"></i></div>
                                    Assignments
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-assignment')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-assignment')); ?>">View</a></li>
                                </ul>
                            </li>

                            <a class="nav-link" href="<?php echo e(url('/admin/student-assignment')); ?>">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-file-lines"></i></div>
                                Students Assignment
                            </a>
                                                       
                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-regular fa-newspaper"></i></div>
                                    Test
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-test')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-test')); ?>">View</a></li>
                                </ul>
                            </li>

                             <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                    Trainer
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-trainer')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-trainer')); ?>">View</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                     Certificate
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-certificate')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-certificate')); ?>">View</a></li>
                                </ul>
                            </li><hr>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                    Choose Us
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-choose')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-choose')); ?>">View</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown text-dark">
                                <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                    Trainer
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/add-hometrainer')); ?>">Add</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(url('/admin/view-hometrainer')); ?>">View</a></li>
                                </ul>
                            </li>

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Admin
                    </div>
                </nav>
            </div>
            <?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/includes/sidebar.blade.php ENDPATH**/ ?>