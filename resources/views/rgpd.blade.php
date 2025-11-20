<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de confidentialité (RGPD) - Screllum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-blue-900 p-5">
        <h1 class="text-white text-4xl">Screllum</h1>
    </header>
    <main class="p-8 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Politique de confidentialité (RGPD)</h1>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">1. Responsable du traitement</h2>
            <p class="mb-4">Le responsable du traitement des données personnelles collectées sur Screllum est [Nom de l'organisation].</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">2. Données collectées</h2>
            <p class="mb-4">Nous collectons les données personnelles suivantes :</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Nom et prénom</li>
                <li>Adresse e-mail</li>
                <li>Données de connexion et d'utilisation du service</li>
                <li>Informations relatives aux projets et tâches créées</li>
            </ul>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">3. Finalité du traitement</h2>
            <p class="mb-4">Les données collectées sont utilisées pour :</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Gérer votre compte utilisateur</li>
                <li>Fournir les fonctionnalités de gestion de projets</li>
                <li>Améliorer nos services</li>
                <li>Assurer la sécurité du service</li>
            </ul>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">4. Base légale du traitement</h2>
            <p class="mb-4">Le traitement de vos données repose sur votre consentement et l'exécution du contrat de service.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">5. Durée de conservation</h2>
            <p class="mb-4">Vos données sont conservées pendant la durée d'utilisation du service et peuvent être supprimées sur demande.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">6. Vos droits</h2>
            <p class="mb-4">Conformément au RGPD, vous disposez des droits suivants :</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Droit d'accès à vos données personnelles</li>
                <li>Droit de rectification de vos données</li>
                <li>Droit à l'effacement (« droit à l'oubli »)</li>
                <li>Droit à la limitation du traitement</li>
                <li>Droit à la portabilité des données</li>
                <li>Droit d'opposition au traitement</li>
            </ul>
            <p class="mb-4">Pour exercer ces droits, veuillez nous contacter.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">7. Sécurité des données</h2>
            <p class="mb-4">Nous mettons en œuvre des mesures techniques et organisationnelles appropriées pour protéger vos données contre tout accès, modification, divulgation ou destruction non autorisés.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">8. Transfert de données</h2>
            <p class="mb-4">Vos données ne sont pas transférées en dehors de l'Union Européenne.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">9. Cookies</h2>
            <p class="mb-4">Screllum utilise des cookies techniques nécessaires au fonctionnement du service. Vous pouvez configurer votre navigateur pour refuser les cookies, mais cela peut limiter certaines fonctionnalités.</p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-3">10. Contact</h2>
            <p class="mb-4">Pour toute question concernant cette politique de confidentialité ou pour exercer vos droits, vous pouvez nous contacter via l'adresse mail : axel.baloh@etu.unistra.fr.</p>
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
