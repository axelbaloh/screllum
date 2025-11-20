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
                        @if($project->canEdit)
                            <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                    wire:click="editProject({{ $project->project_id }})">
                                Edit
                            </button>
                        @endif
                        @if($project->canDelete)
                            <button class="border bg-red-600 text-white font-semibold rounded m-3 p-2 hover:bg-red-700"
                                    wire:click="delete({{ $project->project_id }})">
                                Delete
                            </button>
                        @endif
                        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                wire:click="showDetail({{ $project->project_id }})">
                            Détail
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

    @if ($detailProject)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-lg rounded shadow p-6 flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold">{{ $detailProject->title }}</h2>
                    <button wire:click="closeDetail" class="text-gray-500 hover:text-gray-700">&times;</button>
                </div>
                <div class="text-sm text-gray-700 whitespace-pre-line">
                    {{ $detailProject->description ?: 'Aucune description.' }}
                </div>
                <div class="text-xs text-gray-500">
                    Créé le {{ $detailProject->created_at?->format('d/m/Y') }}
                </div>
                <div class="flex justify-end">
                    <button wire:click="closeDetail"
                            class="px-4 py-2 bg-blue-700 hover:bg-blue-600 text-gray-50 rounded">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
