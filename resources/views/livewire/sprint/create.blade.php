<div>
    <h1 class="text-2xl font-bold mb-4">Nouveau Sprint</h1>

    <form class="space-y-4" wire:submit="create">
        <p>
            <label class="block text-sm font-medium mb-1">Nom du sprint</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="Sprint 1" wire:model="form.name" required>
            @error('form.name')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label class="block text-sm font-medium mb-1">Date de commencement</label>
            <input class="border rounded px-3 py-2 w-full" type="date" wire:model.live="form.start_date" required>
            @error('form.start_date')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label class="block text-sm font-medium mb-1">Date de fin</label>
            <input class="border rounded px-3 py-2 w-full bg-gray-100 text-gray-600" type="date" wire:model="form.end_date" readonly disabled>
            <span class="text-xs text-gray-500">Calculée automatiquement (7 jours après le début)</span>
            @error('form.end_date')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>

        <button class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600" type="submit">Créer</button>
    </form>
</div>
