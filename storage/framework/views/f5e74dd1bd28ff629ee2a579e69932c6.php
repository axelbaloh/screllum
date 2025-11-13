<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Screllum'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <header class="bg-blue-900 p-5 flex justify-between items-center">
        <h1 class="text-white text-4xl">Screllum</h1>
        <?php if(auth()->guard()->check()): ?>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200" type="submit" class="bg-white">Logout</button>
            </form>
        <?php endif; ?>
    </header>
    <main>
        <?php echo e($slot); ?>

    </main>
    <footer>

    </footer>
        <?php
        $__scriptKey = '1141262222-0';
        ob_start();
    ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/components/layout/base.blade.php ENDPATH**/ ?>