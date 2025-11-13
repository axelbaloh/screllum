<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screllum | Connexion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-900 flex flex-col min-h-screen"></body>
    <main class="flex flex-1 flex-col justify-center items-center gap-3">
        <form class="flex flex-col items-center gap-3 p-6" action="{{ route('login') }}" method="POST">
            @csrf
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="email">Email</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                @error('email')
                    <span class="text-red-500 block mt-1 text-sm">{{ $message }}</span>
                @enderror
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="password">Mot de passe</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="password" name="password" placeholder="Password" required>
                @error('password')
                    <span class="text-red-500 block mt-1 text-sm">{{ $message }}</span>
                @enderror
            </p>
            <p><button class="border bg-white rounded p-1" type="submit">Login</button></p>
        </form>
        <a href="{{ route('inscription') }}" class="text-white mt-4 underline">Don't have an account? Sign up</a>
    </main>
    <footer class="py-4">
        <p class="text-center text-gray-100 mt-10">© 2025 Screllum. All rights reserved.</p>
    </footer>
</body>
</html>
