<div>
    <h1 class="text-2xl">Create project</h1>

    <form class="space-y-2" wire:submit="create">
        <p>
            <input class="border" type="text" placeholder="Title" wire:model="form.title" required>
            @error('form.title')
                <span class="text-red-500 block">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <textarea class="border" type="text" placeholder="Description" wire:model="form.description"></textarea>
            @error('form.description')
                <span class="text-red-500 block">{{ $message }}</span>
            @enderror
        </p>
        <button class="border" type="submit">save</button>
    </form>
</div>
