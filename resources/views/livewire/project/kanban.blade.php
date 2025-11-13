

<div class="flex flex-col">

    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2">
        <h2 class="text-3xl text-gray-50 m-1 flex-grow">{{ $project->title }}</h2>
        <button wire:click="createEpic" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouvelle Epic</button>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouveau Sprint</button>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Partager</button>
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
            <div class="grid grid-cols-2 gap-8">
                {{-- Epics Section --}}
                <div>
                    <livewire:epic.listing :project="$project" :key="'epic-listing-' . $project->project_id" />
                </div>

                {{-- Sprints Section --}}
                <div>
                    <ul class="space-y-2">
                        @foreach ($sprints as $sprint)
                            <li class="border p-2 bg-gray-50 rounded">
                                <strong>{{ $sprint->name }}</strong>
                            </li>
                        @endforeach
                    </ul>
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
</div>
