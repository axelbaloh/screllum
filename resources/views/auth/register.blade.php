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
        <form class="flex flex-col items-center gap-3 p-6" action="{{ route('signup') }}" method="POST">
            @csrf
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="name">Nom</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="text" name="name" placeholder="Name" value="{{ old(key: 'name') }}" required>
                @error('name')
                    <span class="text-red-500 block mt-1 text-sm">{{ $message }}</span>
                @enderror
            </p>
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="firstname">Prénom</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="text" name="firstname" placeholder="Firstname" value="{{ old('firstname') }}" required>
                @error('firstname')
                    <span class="text-red-500 block mt-1 text-sm">{{ $message }}</span>
                @enderror
            </p>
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
            <p class="flex flex-col gap-1">
                <label class="text-gray-50" for="password">Confirmer le mot de passe</label>
                <input class="border border-gray-300 bg-gray-50 rounded px-3 py-2 w-64 text-left" type="password" name="password_confirmation" placeholder="Confirm password" required>
                @error('password_confirmation')
                    <span class="text-red-500 block mt-1 text-sm">{{ $message }}</span>
                @enderror
            </p>
            <p><button class="border bg-gray-50 text-blue-900 font-semibold rounded mt-3 p-2 w-64 hover:bg-gray-200" type="submit">Sign up</button></p>
        </form>

        <a href="{{ route('connexion') }}" class="text-white mt-4 underline hover:text-gray-200">Already have an account? Sign in</a>
    </main>

    <footer class="bg-gray-100 p-6 text-center text-sm text-gray-600 border-t">
        <div class="flex justify-center gap-6 mb-2">
            <a href="{{ route('accessibility') }}" class="hover:text-blue-600 hover:underline">Accessibilité</a>
            <a href="{{ route('cgu') }}" class="hover:text-blue-600 hover:underline">CGU</a>
            <a href="{{ route('rgpd') }}" class="hover:text-blue-600 hover:underline">RGPD</a>
        </div>
        <p>&copy; {{ date('Y') }} Screllum. Tous droits réservés.</p>
    </footer>
</body>
</html>
