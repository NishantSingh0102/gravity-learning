

<?php $__env->startPush('title'); ?>
<title>All Test</title>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Test</h5>
                <a href="<?php echo e(url('admin/add-test')); ?>" class="btn btn-primary btn-sm">+ Add Test</a>
            </div>
            <?php $__sessionArgs = ['msg'];
if (session()->has($__sessionArgs[0])) :
if (isset($value)) { $__sessionPrevious[] = $value; }
$value = session()->get($__sessionArgs[0]); ?>
                    <div class="alert alert-success"><?php echo e(session('msg')); ?></div>
            <?php unset($value);
if (isset($__sessionPrevious) && !empty($__sessionPrevious)) { $value = array_pop($__sessionPrevious); }
if (isset($__sessionPrevious) && empty($__sessionPrevious)) { unset($__sessionPrevious); }
endif;
unset($__sessionArgs); ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Marks</th>
                                <th>Last Date</th>
                                <th>Time Limit</th>
                                <th>Test Link</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($tests->count() > 0): ?>
                            <?php $__currentLoopData = $tests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $test): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                
                                <td><?php echo e($loop -> iteration); ?></td>
                                <td><?php echo e($test -> t_title); ?></td>
                                <td><?php echo e($test ->course?->c_name ?? 'N/A'); ?></td>
                                <td><?php echo e($test -> t_t_mark); ?></td>
                                <td><?php echo e($test -> t_date); ?></td>
                                <td><?php echo e($test -> t_time); ?></td>
                                <td>
                                    <a href="<?php echo e($test->t_link); ?>" target="_blank" class="btn btn-info btn-sm">
                                        View File
                                    </a>
                                </td>
                                <td><?php echo e($test -> t_description); ?></td>
                                <td>
                                    <a href="<?php echo e(url('admin/edit-test/'.$test->t_id)); ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-pen"></i></a>
                                    <form class="d-inline" action="<?php echo e(url('admin/delete-test/'.$test->t_id)); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('delete'); ?>
                                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-primary fw-bold">
                                        No More Data Found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.includes.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/admin/view-test.blade.php ENDPATH**/ ?>