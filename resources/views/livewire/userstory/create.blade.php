<div>
    <h1 class="text-2xl font-bold mb-4">Nouvelle User Story</h1>

    <form class="space-y-4" wire:submit="create">
        <p>
            <label class="block text-sm font-medium mb-1">Nom</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="US01 - Nom de la user story" wire:model="form.name" required>
            <span class="text-xs text-gray-500">Format requis : USXX - nom (ex: US01 - Connexion utilisateur)</span>
            @error('form.name')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea class="border rounded px-3 py-2 w-full" placeholder="Description" wire:model="form.description" rows="3" required></textarea>
            @error('form.description')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </p>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Sprints (sélection multiple)</label>
                <div class="border rounded px-3 py-2 space-y-2 max-h-40 overflow-y-auto">
                    @forelse ($sprints as $s)
                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                            <input type="checkbox" wire:model="assign_sprint_ids" value="{{ $s->sprint_id }}" class="rounded">
                            <span class="text-sm">{{ $s->name }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-gray-400">Aucun sprint disponible</p>
                    @endforelse
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">État dans les sprints</label>
                <select class="border rounded px-3 py-2 w-full" wire:model="assign_state_id">
                    <option value="">-- Aucun état --</option>
                    @foreach ($states as $st)
                        <option value="{{ $st->state_id }}">{{ ucfirst($st->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600" type="submit">Créer</button>
    </form>
</div>
