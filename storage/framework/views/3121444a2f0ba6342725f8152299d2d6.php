<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screllum | Connexion</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-blue-900 flex flex-col min-h-screen"></body>
    <main class="flex flex-1 flex-col justify-center items-center gap-3">
        <form class="flex flex-col items-center gap-3 p-6" action="<?php echo e(route('signup')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="name">Nom</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="text" name="name" placeholder="Name" value="<?php echo e(old(key: 'name')); ?>" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 block mt-1 text-sm"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="firstname">Prénom</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="text" name="firstname" placeholder="Firstname" value="<?php echo e(old('firstname')); ?>" required>
                <?php $__errorArgs = ['firstname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 block mt-1 text-sm"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="email">Email</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="email" name="email" placeholder="Email" value="<?php echo e(old('email')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 block mt-1 text-sm"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="password">Mot de passe</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="password" name="password" placeholder="Password" required>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 block mt-1 text-sm"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="password">Confirmer le mot de passe</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="password" name="password_confirmation" placeholder="Confirm password" required>
                <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 block mt-1 text-sm"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </p>
            <p><button class="border bg-gray-50 text-blue-900 font-semibold rounded mt-3 p-2 w-64 hover:bg-gray-200" type="submit">Sign up</button></p>
        </form>

        <a href="<?php echo e(route('connexion')); ?>" class="text-white mt-4 underline hover:text-gray-200">Already have an account? Sign in</a>
    </main>

    <footer class="py-4">
        <p class="text-center text-gray-100 mt-10">© 2025 Screllum. All rights reserved.</p>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/auth/register.blade.php ENDPATH**/ ?>