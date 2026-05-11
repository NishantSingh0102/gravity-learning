<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
        <?php echo $__env->yieldPushContent('title'); ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"rel="stylesheet">
     </head>
    <body class="dark-mode">

    
        <?php echo $__env->make('user.includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->make('user.includes.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
        </script>
    </body>
</html><?php /**PATH C:\Users\NISHANT\Desktop\Laravel\gravity-learning\resources\views/user/includes/main.blade.php ENDPATH**/ ?>