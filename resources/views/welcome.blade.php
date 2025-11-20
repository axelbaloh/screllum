<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screllum | Accueil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-900 flex flex-col min-h-screen overflow-hidden">
    <div class="flex flex-1 justify-around items-center">
        <main class="w-1/3 max-w-md p-8 pr-0 flex flex-col justify-center">
            <h1 class="text-center text-gray-100 text-6xl m-2">Screllum</h1>
            <!-- Barre horizontale alignée à droite et qui s'étend jusqu'au diviseur -->
            <div class="w-full h-1 bg-white mt-4 mb-6"></div>
            <section>
                <h2 class="text-center text-gray-100 text-2xl m-2">Connectez ou Inscrivez vous pour accéder à l'application</h2>
                <div class="flex flex-col items-center justify-center  gap-4">
                    <p><button class="border rounded bg-gray-100 p-3"><a class="text-xl" href="{{ route('connexion') }}">Connectez-vous</a></button></p>
                    <p><button class="border rounded bg-gray-100 p-3"><a class="text-xl" href="{{ route('inscription') }}">Inscrivez-vous</a></button></p>
                </div>
            </section>
        </main>
        <aside>
            <img class="mx-auto mt-10 w-150" src="{{ asset('images/gestion_de_projet.webp') }}"/>
        </aside>
    </div>
    <footer class="bg-gray-100 p-6 text-center text-sm text-gray-600 border-t">
        <div class="flex justify-center gap-6 mb-3">
            <a href="{{ route('accessibility') }}" class="hover:text-blue-600 hover:underline">Accessibilité</a>
            <a href="{{ route('cgu') }}" class="hover:text-blue-600 hover:underline">CGU</a>
            <a href="{{ route('rgpd') }}" class="hover:text-blue-600 hover:underline">RGPD</a>
            <p>&copy; {{ date('Y') }} Screllum. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
