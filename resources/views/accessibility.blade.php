<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accessibilité - Screllum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-blue-900 p-5">
        <h1 class="text-white text-4xl">Screllum</h1>
    </header>
    <main class="p-8 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Déclaration d'accessibilité</h1>

        <section class="mb-6">
            <p class="mb-4">Screllum s'engage à rendre son site accessible conformément au Référentiel Général d'Amélioration de l'Accessibilité (RGAA).</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">État de conformité</h2>
            <p class="mb-4">Ce site est en cours d'évaluation pour sa conformité au RGAA 4.1.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">Résultats des tests</h2>
            <p class="mb-4">L'audit de conformité est en cours de réalisation.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">Contenus non accessibles</h2>
            <p class="mb-4">Les contenus listés ci-dessous ne sont pas encore accessibles pour les raisons suivantes :</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Non-conformité : certains éléments sont en cours d'amélioration.</li>
            </ul>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">Retour d'information et contact</h2>
            <p class="mb-4">Si vous rencontrez un problème d'accessibilité, veuillez nous contacter via l'adresse mail : axel.baloh@etu.unistra.fr afin que nous puissions vous apporter une solution.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">Amélioration continue</h2>
            <p class="mb-4">Screllum met en œuvre les moyens nécessaires afin d'améliorer progressivement l'accessibilité de son site.</p>
        </section>

        <div class="mt-8">
            <a href="{{ auth()->check() ? route('projects') : route('welcome') }}" class="text-blue-600 hover:underline">← Retour à l'accueil</a>
        </div>
    </main>
    <footer class="bg-gray-100 p-4 text-center text-sm text-gray-600 mt-12">
        <p>&copy; {{ date('Y') }} Screllum. Tous droits réservés.</p>
    </footer>
</body>
</html>
