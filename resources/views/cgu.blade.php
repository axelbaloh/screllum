<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions Générales d'Utilisation - Screllum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-blue-900 p-5">
        <h1 class="text-white text-4xl">Screllum</h1>
    </header>
    <main class="p-8 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Conditions Générales d'Utilisation</h1>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">1. Objet</h2>
            <p class="mb-4">Les présentes Conditions Générales d'Utilisation (CGU) régissent l'utilisation du service Screllum, une plateforme de gestion de projets agiles.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">2. Acceptation des CGU</h2>
            <p class="mb-4">L'accès et l'utilisation de Screllum impliquent l'acceptation pleine et entière des présentes CGU. Si vous n'acceptez pas ces conditions, veuillez ne pas utiliser le service.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">3. Accès au service</h2>
            <p class="mb-4">L'utilisation de Screllum nécessite la création d'un compte utilisateur. Vous vous engagez à fournir des informations exactes et à maintenir la confidentialité de vos identifiants.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">4. Utilisation du service</h2>
            <p class="mb-4">Vous vous engagez à utiliser Screllum de manière responsable et conforme aux lois en vigueur. Toute utilisation abusive, frauduleuse ou illégale est strictement interdite.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">5. Propriété intellectuelle</h2>
            <p class="mb-4">Tous les éléments du service Screllum (textes, graphiques, logiciels) sont protégés par les droits de propriété intellectuelle. Toute reproduction non autorisée est interdite.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">6. Responsabilité</h2>
            <p class="mb-4">Screllum s'efforce d'assurer la disponibilité et la sécurité du service, mais ne peut garantir une absence totale d'interruptions ou d'erreurs.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">7. Modification des CGU</h2>
            <p class="mb-4">Screllum se réserve le droit de modifier les présentes CGU à tout moment. Les utilisateurs seront informés des modifications importantes.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">8. Contact</h2>
            <p class="mb-4">Pour toute question concernant ces CGU, vous pouvez nous contacter via l'adresse mail : axel.baloh@etu.unistra.fr .</p>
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
