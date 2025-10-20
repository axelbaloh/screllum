<x-layout.base title="welcome">
    <h1>Connectez ou Inscrivez vous pour accéder à l'application</h1>

    <button><a href="{{ route('connexion') }}">Connectez-vous</a></button>
    <button><a href="{{ route('inscription') }}">Inscrivez-vous</a></button>
</x-layout.base>

