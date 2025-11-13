

<div class="flex flex-col">

    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2">
        <h2 class="text-3xl text-gray-50 m-1 flex-grow">{{ $project->title }}</h2>
        @if($canCreateEpic)
            <button wire:click="createEpic" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouvelle Epic</button>
        @endif
        @if($canCreateSprint)
            <button wire:click="createSprint" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouveau Sprint</button>
        @endif
        <button wire:click="openShareModal" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Partager</button>
    </div>

    <div class="flex">
        {{-- Aside navigation --}}
        <aside class="w-64 flex flex-col bg-blue-900 p-4 h-screen overflow-hidden">
            <h3 class="text-lg font-semibold mb-4 text-gray-50">Navigation</h3>
            <nav class="space-y-2">
                <a href="{{ route('projects') }}" class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📋 Liste des projets
                </a>
                <a href="{{ route('projects.kanban', $project->project_id) }}"
                    class="block px-4 py-2 rounded bg-blue-500 text-white">
                    📊 Kanban - {{ $project->title }}
                </a>
            </nav>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 p-6 overflow-x-auto">
            <div class="flex gap-8 items-start">
                {{-- Epics Section --}}
                <div class="flex-shrink-0 overflow-x-auto">
                    <livewire:epic.listing :project="$project" :key="'epic-listing-' . $project->project_id" />
                </div>

                {{-- Sprints Section --}}
                <div class="flex-shrink-0">
                    <div class="space-y-4 flex gap-8">
                        @forelse ($sprints as $sprint)
                            <div class="border p-3 bg-gray-500 rounded relative" style="width: 900px;">
                                <div class="flex items-center justify-between mb-2">
                                    <strong class="text-lg text-gray-50">{{ $sprint->name }}</strong>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-600">{{ optional($sprint->start_date)->format('d/m/Y') }} → {{ optional($sprint->end_date)->format('d/m/Y') }}</span>
                                        @if($canManageSprint)
                                            <div class="relative">
                                                <button wire:click="toggleSprintDropdown({{ $sprint->sprint_id }})" class="border bg-gray-100 rounded px-2 py-1 hover:bg-gray-200">...</button>
                                                @if ($openDropdownSprintId === $sprint->sprint_id)
                                                    <div class="absolute right-0 mt-1 w-48 bg-white border rounded-lg shadow-lg z-10">
                                                        <button wire:click="editSprint({{ $sprint->sprint_id }})" class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded-t-lg">Modifier</button>
                                                        <button wire:click="deleteSprint({{ $sprint->sprint_id }})" class="block w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 rounded-b-lg">Supprimer</button>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <livewire:sprint.board :sprint="$sprint" :key="'sprint-board-' . $sprint->sprint_id" />
                            </div>
                        @empty
                            <div class="text-sm text-gray-600">Aucun sprint pour ce projet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Epic Form (Create only) --}}
    @if ($showEpicForm == 'create')
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showEpicForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicForm', null)">✕</button>
                <livewire:epic.create :projectId="$project->project_id" :key="'create-epic'" />
            </div>
        </div>
    @endif

    {{-- Sprint Form (Create/Edit) --}}
    @if ($showSprintForm)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showSprintForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showSprintForm', null)">✕</button>
                @if ($showSprintForm == 'create')
                    <livewire:sprint.create :projectId="$project->project_id" :key="'create-sprint'" />
                @elseif($showSprintForm == 'edit')
                    <livewire:sprint.edit :sprintId="$editingSprintId" :key="'edit-sprint-' . $editingSprintId" />
                @endif
            </div>
        </div>
    @endif

    {{-- Share Modal --}}
    @if ($showShareModal)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="closeShareModal">
            <livewire:project.share :project="$project" :key="'share-project-' . $project->project_id" />
        </div>
    @endif
</div>
