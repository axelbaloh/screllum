<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Screllum' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col h-screen overflow-hidden">
    <header class="bg-blue-900 p-5 flex justify-between items-center flex-shrink-0">
        <h1 class="text-white text-4xl">Screllum</h1>
        @auth
            <div class="flex items-center gap-4">
                <span class="text-gray-50 font-semibold">{{ auth()->user()->firstname }} {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200" type="submit">Logout</button>
                </form>
            </div>
        @endauth
    </header>
    <main class="flex-1 overflow-y-auto">
        {{ $slot }}
    </main>
    <footer class="bg-gray-100 p-6 text-center text-sm text-gray-600 border-t flex-shrink-0">
        <div class="flex justify-center gap-6 mb-3">
            <a href="{{ route('accessibility') }}" class="hover:text-blue-600 hover:underline">Accessibilité</a>
            <a href="{{ route('cgu') }}" class="hover:text-blue-600 hover:underline">CGU</a>
            <a href="{{ route('rgpd') }}" class="hover:text-blue-600 hover:underline">RGPD</a>
        </div>
        <p>&copy; {{ date('Y') }} Screllum. Tous droits réservés.</p>
    </footer>
</body>
</html>
