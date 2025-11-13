<div>
    <h1 class="text-2xl font-bold mb-4">Modifier Epic</h1>

    <form class="space-y-4" wire:submit="edit">
        <p>
            <label class="block text-sm font-medium mb-1">Titre</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="EP01 - Nom de l'epic" wire:model="form.name" required>
            <span class="text-xs text-gray-500">Format requis : EPXX - nom (ex: EP01 - Authentification)</span>
            @error('form.name')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea class="border rounded px-3 py-2 w-full" placeholder="Description" wire:model="form.description" rows="3"></textarea>
            @error('form.description')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label class="block text-sm font-medium mb-1">Couleur (optionnel)</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="#FF5733" wire:model="form.color">
            @error('form.color')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>
        <button class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600" type="submit">Sauvegarder</button>
    </form>
</div>
