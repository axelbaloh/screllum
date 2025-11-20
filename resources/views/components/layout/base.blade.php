<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Screllum' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-blue-900 p-5 flex justify-between items-center">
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
    <main>
        {{ $slot }}
    </main>
    <footer>

    </footer>
    @script
</body>
</html>
