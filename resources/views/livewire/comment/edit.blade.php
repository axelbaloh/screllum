<div>
    <h3 class="text-xl font-bold mb-4">Modifier le Commentaire</h3>

    <form class="space-y-4" wire:submit="edit">
        <div>
            <label class="block text-sm font-medium mb-1">Contenu</label>
            <textarea
                class="border rounded px-3 py-2 w-full"
                placeholder="Écrivez votre commentaire..."
                wire:model="form.content"
                rows="4"
                required
            ></textarea>
            @error('form.content')
                <span class="text-red-500 block text-sm">{{ $message }}</span>
            @enderror
        </div>
        <button
            class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600"
            type="submit"
        >
            Mettre à jour
        </button>
    </form>
</div>
