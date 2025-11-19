<div>
    <div class="mb-4">
        <input
            type="text"
            wire:model.live="search"
            placeholder="Rechercher un projet..."
            class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
    </div>

    <p>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200" type="button" wire:click="$set('project_form', 'create')">Add new</button>
        @error('form.project_id')
            <span class="text-red-500 block">{{ $message }}</span>
        @enderror
    </p>
    <ul class="space-y-2 m-2">
        @foreach ($projects as $project)
            <li wire:key="{{ $project->project_id }}" class="border p-2 hover:bg-gray-100 cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-center text-xl">
                        <a href="{{ route('projects.kanban', $project->project_id) }}" class="text-blue-700 hover:underline">
                            {{ $project->title }}
                        </a>
                    </h3>
                    <div>
                        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                wire:click="editProject({{ $project->project_id }})">
                            Edit
                        </button>
                        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                wire:click="delete({{ $project->project_id }})">
                            Delete
                        </button>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    @if ($project_form)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center" wire:click.self="$set('project_form', null)">
            <div class="bg-white p-5 relative max-w-xl w-full">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600" wire:click="$set('project_form', null)">✕</button>
                @if ($project_form == 'create')
                    <livewire:project.create />
                @elseif($project_form == 'edit')
                    <livewire:project.edit :projectId="$editingProjectId" :key="'edit-project-' . $editingProjectId" />
                @endif
            </div>
        </div>
    @endif

</div>
