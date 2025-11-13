<div>
    <h1 class="text-2xl">Edit project</h1>

    <form class="space-y-2" wire:submit="edit">
        <p>
            <input class="border" type="text" placeholder="TItle" wire:model="form.title" value="{{ old('form.title') }}" required>
            @error('form.title')
                <span class="text-red-500 block">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <textarea class="border" type="text" placeholder="Description" wire:model="form.description">{{ old('form.description') }}</textarea>
            @error('form.description')
                <span class="text-red-500 block">{{ $message }}</span>
            @enderror
        </p>
        <button class="border" type="submit">save</button>
    </form>
</div>
