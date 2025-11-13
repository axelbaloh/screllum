<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screllum | Accueil</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-blue-900 flex flex-col min-h-screen">
    <div class="flex flex-1 justify-around items-center">
        <main class="w-1/3 max-w-md p-8 pr-0 flex flex-col justify-center">
            <h1 class="text-center text-gray-100 text-6xl m-2">Screllum</h1>
            <!-- Barre horizontale alignée à droite et qui s'étend jusqu'au diviseur -->
            <div class="w-full h-1 bg-white mt-4 mb-6"></div>
            <section>
                <h2 class="text-center text-gray-100 text-2xl m-2">Connectez ou Inscrivez vous pour accéder à l'application</h2>
                <div class="flex flex-col items-center justify-center  gap-4">
                    <p><button class="border rounded bg-gray-100 p-3"><a class="text-xl" href="<?php echo e(route('connexion')); ?>">Connectez-vous</a></button></p>
                    <p><button class="border rounded bg-gray-100 p-3"><a class="text-xl" href="<?php echo e(route('inscription')); ?>">Inscrivez-vous</a></button></p>
                </div>
            </section>
        </main>
        <aside>
            <img class="mx-auto mt-10 w-150" src="<?php echo e(asset('images/gestion_de_projet.webp')); ?>"/>
        </aside>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/welcome.blade.php ENDPATH**/ ?>