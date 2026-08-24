<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sistem Prediksi IPK'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="min-h-screen overflow-x-hidden bg-[#f6f8fc] font-sans text-slate-800 antialiased">
    <?php echo $__env->yieldContent('sidebar'); ?>

    <button type="button" data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/40 lg:hidden"
        aria-label="Tutup sidebar"></button>

    <div class="min-h-screen transition-all duration-300 lg:pl-24 xl:pl-28">
        <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="min-h-[calc(100vh-65px)] px-4 py-5 sm:px-6 lg:px-7">
            <div class="mx-auto w-full max-w-[1600px]">
                <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>

        <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH /Users/mac/Downloads/sistem-prediksi-ipk-ann-terintegrasi 2/resources/views/layouts/app.blade.php ENDPATH**/ ?>