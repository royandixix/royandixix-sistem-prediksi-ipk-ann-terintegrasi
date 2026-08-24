<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Sistem Prediksi IPK'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/app.css',
        'resources/js/app.js',
    ]); ?>

    <?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>
</head>
<body class="font-sans antialiased">
    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /Users/mac/Downloads/sistem-prediksi-ipk-ann-terintegrasi 2/resources/views/layouts/guest.blade.php ENDPATH**/ ?>