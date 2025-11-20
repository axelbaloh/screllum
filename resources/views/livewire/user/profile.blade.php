<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">Mon Profil</h2>

    {{-- Informations personnelles --}}
    <div class="mb-8">
        <h3 class="text-xl font-semibold mb-4">Informations personnelles</h3>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit="updateProfile" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Prénom</label>
                <input type="text" wire:model="firstname" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('firstname') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nom</label>
                <input type="text" wire:model="name" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" wire:model="email" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="border bg-blue-600 text-white font-semibold rounded px-4 py-2 hover:bg-blue-700">
                Mettre à jour
            </button>
        </form>
    </div>

    {{-- Modification du mot de passe --}}
    <div>
        <h3 class="text-xl font-semibold mb-4">Changer le mot de passe</h3>

        @if (session()->has('password_message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('password_message') }}
            </div>
        @endif

        <form wire:submit="updatePassword" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Mot de passe actuel</label>
                <input type="password" wire:model="current_password" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('current_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
                <input type="password" wire:model="new_password" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('new_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Confirmer le nouveau mot de passe</label>
                <input type="password" wire:model="new_password_confirmation" class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="border bg-blue-600 text-white font-semibold rounded px-4 py-2 hover:bg-blue-700">
                Changer le mot de passe
            </button>
        </form>
    </div>
</div>
