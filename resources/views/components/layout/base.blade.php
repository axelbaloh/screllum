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
        <a href="{{ route('projects') }}" class="text-white text-4xl font-bold">Screllum</a>
        @auth
            <div class="flex items-center gap-4">
                <span class="text-gray-50 font-semibold">{{ auth()->user()->firstname }} {{ auth()->user()->name }}</span>
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="text-white hover:text-gray-200 p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg z-10">
                        <a href="{{ route('profile') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-t-lg text-gray-700">Mon profil</a>
                        <form action="{{ route('logout') }}" method="POST" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 rounded-b-lg text-gray-700">Déconnexion</button>
                        </form>
                    </div>
                </div>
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
