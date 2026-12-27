<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(isset($title) ? $title.' | ' : ''); ?><?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex min-h-screen flex-col">
    <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="flex-1"><?php echo e($slot); ?></main>
    <footer class="mt-10 border-t border-line bg-white">
        <p class="wrap py-6 text-sm text-muted">الدفع والاستلام يتمان مباشرة بين البائع والمشتري. عاين المنتج قبل أن تدفع.</p>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/layouts/app.blade.php ENDPATH**/ ?>