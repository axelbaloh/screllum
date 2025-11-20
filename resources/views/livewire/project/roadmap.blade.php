<div class="flex flex-col h-screen overflow-hidden">
    {{-- Header --}}
    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2 flex-shrink-0">
        <h2 class="text-3xl text-gray-50 m-1">{{ $project->title }} - Roadmap</h2>
        <input
            type="text"
            wire:model.live="search"
            placeholder="Rechercher epic ou userstory..."
            class="flex-grow border rounded px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-white"
        />
    </div>

    <div class="flex flex-1 overflow-hidden">
        {{-- Sidebar --}}
        <aside class="w-64 flex flex-col bg-blue-900 p-4 flex-shrink-0">
            <h3 class="text-lg font-semibold mb-4 text-gray-50">Navigation</h3>
            <nav class="space-y-2">
                <a href="{{ route('projects') }}" class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📋 Liste des projets
                </a>
                <a href="{{ route('projects.kanban', $project->project_id) }}"
                    class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📊 Kanban
                </a>
                <a href="{{ route('projects.roadmap', $project->project_id) }}"
                    class="block px-4 py-2 rounded bg-blue-500 text-white">
                    🗓️ Roadmap
                </a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 p-6 overflow-auto">
            @if($sprints->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">Aucun sprint créé pour ce projet.</p>
                    <p class="text-gray-400 text-sm mt-2">Créez des sprints depuis le Kanban pour visualiser la roadmap.</p>
                </div>
            @else
                {{-- Statistiques détaillées --}}
                <div class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">📊 Statistiques du Projet</h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {{-- Statistiques par statut --}}
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-700">Répartition des tâches</h4>
                            <div class="space-y-4">
                                {{-- À faire --}}
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-gray-700">À faire</span>
                                        <span class="text-sm font-bold text-gray-900">{{ $todoCount }} / {{ $totalTasks }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-gray-500 h-3 rounded-full" style="width: {{ $totalTasks > 0 ? ($todoCount / $totalTasks * 100) : 0 }}%"></div>
                                    </div>
                                </div>

                                {{-- En cours --}}
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-yellow-700">En cours</span>
                                        <span class="text-sm font-bold text-yellow-900">{{ $inProgressCount }} / {{ $totalTasks }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-yellow-500 h-3 rounded-full" style="width: {{ $totalTasks > 0 ? ($inProgressCount / $totalTasks * 100) : 0 }}%"></div>
                                    </div>
                                </div>

                                {{-- Terminé --}}
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-green-700">Terminé</span>
                                        <span class="text-sm font-bold text-green-900">{{ $doneCount }} / {{ $totalTasks }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-green-500 h-3 rounded-full" style="width: {{ $totalTasks > 0 ? ($doneCount / $totalTasks * 100) : 0 }}%"></div>
                                    </div>
                                </div>

                                {{-- En retard --}}
                                @if($lateCount > 0)
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-red-700">⚠️ En retard</span>
                                        <span class="text-sm font-bold text-red-900">{{ $lateCount }} / {{ $totalTasks }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-red-500 h-3 rounded-full" style="width: {{ $totalTasks > 0 ? ($lateCount / $totalTasks * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Graphique en secteurs (Pie Chart) --}}
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-700">Répartition visuelle</h4>
                            <div class="flex items-center justify-center">
                                @if($totalTasks > 0)
                                    @php
                                        $todoPercent = round(($todoCount / $totalTasks) * 100);
                                        $inProgressPercent = round(($inProgressCount / $totalTasks) * 100);
                                        $donePercent = 100 - $todoPercent - $inProgressPercent; // Ajuster pour éviter les problèmes d'arrondi
                                    @endphp
                                    <div class="relative w-64 h-64">
                                        <svg viewBox="0 0 100 100" class="transform -rotate-90">
                                            {{-- Terminé (vert) --}}
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#22c55e" stroke-width="20"
                                                    stroke-dasharray="{{ $donePercent * 2.51 }} 251" />
                                            {{-- En cours (jaune) --}}
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#eab308" stroke-width="20"
                                                    stroke-dasharray="{{ $inProgressPercent * 2.51 }} 251"
                                                    stroke-dashoffset="{{ -$donePercent * 2.51 }}" />
                                            {{-- À faire (gris) --}}
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#6b7280" stroke-width="20"
                                                    stroke-dasharray="{{ $todoPercent * 2.51 }} 251"
                                                    stroke-dashoffset="{{ -($donePercent + $inProgressPercent) * 2.51 }}" />
                                        </svg>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="text-center">
                                                <div class="text-3xl font-bold text-gray-800">{{ $donePercent }}%</div>
                                                <div class="text-xs text-gray-500">Complété</div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-gray-400">Aucune tâche à afficher</p>
                                @endif
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                                <div>
                                    <div class="w-4 h-4 bg-gray-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">À faire</div>
                                    <div class="text-gray-600">{{ $todoCount }}</div>
                                </div>
                                <div>
                                    <div class="w-4 h-4 bg-yellow-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">En cours</div>
                                    <div class="text-gray-600">{{ $inProgressCount }}</div>
                                </div>
                                <div>
                                    <div class="w-4 h-4 bg-green-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">Terminé</div>
                                    <div class="text-gray-600">{{ $doneCount }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Calendrier hebdomadaire des sprints --}}
                <div class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Calendrier des Sprints</h3>
                    @php
                        $first = $sprints->min('start_date');
                        $last = $sprints->max('end_date');
                        $start = \Carbon\Carbon::parse($first)->startOfWeek();
                        $end = \Carbon\Carbon::parse($last)->endOfWeek();
                        $weeks = [];
                        $current = $start->copy();
                        while ($current <= $end) {
                            $weeks[] = $current->copy();
                            $current->addWeek();
                        }
                    @endphp
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse">
                            <thead>
                                <tr>
                                    @foreach($weeks as $week)
                                        <th class="px-4 py-2 text-xs font-bold text-blue-900 bg-blue-50 border">Semaine {{ $week->isoWeek() }}<br><span class="text-gray-500">{{ $week->format('d/m') }} - {{ $week->copy()->endOfWeek()->format('d/m') }}</span></th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @foreach($weeks as $week)
                                        <td class="align-top px-4 py-2 border bg-white min-w-[120px]">
                                            @foreach($sprints as $sprint)
                                                @php
                                                        $sprintStart = \Carbon\Carbon::parse($sprint->start_date)->startOfWeek();
                                                        $sprintEnd = \Carbon\Carbon::parse($sprint->end_date)->endOfWeek();
                                                @endphp
                                                @if($week >= $sprintStart && $week <= $sprintEnd)
                                                    <div class="mb-2 p-2 rounded bg-blue-100 border border-blue-400 shadow text-blue-900 text-xs font-semibold">
                                                        {{ $sprint->name }}<br>
                                                        <span class="text-gray-600">{{ $sprint->start_date->format('d/m') }} → {{ $sprint->end_date->format('d/m') }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Epics et leur avancement --}}
                <div class="mt-12">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Epics et Avancement</h3>

                    @forelse($epics as $epic)
                        @php
                            $matchEpic = !empty($search) && stripos($epic->name, $search) !== false;
                        @endphp
                        <div class="mb-6 bg-white rounded-lg shadow-md border-l-4 border-{{ $epic->color ?? 'blue' }}-500 p-4 {{ $matchEpic ? 'ring-4 ring-green-400' : '' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-3 rounded-full bg-{{ $epic->color ?? 'blue' }}-500"></div>
                                    <h4 class="text-lg font-semibold text-gray-800">{{ $epic->name }}</h4>
                                    <span class="text-sm text-gray-500">({{ $epic->userstories->count() }} user stories)</span>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold {{ $epic->progress == 100 ? 'text-green-600' : 'text-blue-600' }}">
                                        {{ $epic->progress }}%
                                    </div>
                                    <div class="text-xs text-gray-500">Complété</div>
                                </div>
                            </div>

                            {{-- Barre de progression --}}
                            <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                                <div class="h-3 rounded-full transition-all duration-300 {{ $epic->progress == 100 ? 'bg-green-600' : 'bg-blue-600' }}" style="width: {{ $epic->progress }}%"></div>
                            </div>

                            @if($epic->description)
                                <p class="text-sm text-gray-600 mb-3">{{ $epic->description }}</p>
                            @endif

                            {{-- User stories correspondantes à la recherche --}}
                            @if(!empty($search))
                                @php
                                    $matchingStories = $epic->userstories->filter(function($story) use ($search) {
                                        return stripos($story->name, $search) !== false;
                                    });
                                @endphp
                                @if($matchingStories->count() > 0)
                                    <div class="mb-3">
                                        <h5 class="text-sm font-semibold text-green-700 mb-1">Correspondances</h5>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($matchingStories as $ms)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-50 text-green-800 ring-2 ring-green-400">
                                                    {{ $ms->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif

                            {{-- Distribution des tâches par sprint --}}
                            <div class="grid grid-cols-{{ min($sprints->count(), 6) }} gap-2">
                                @foreach($sprints as $sprint)
                                    @php
                                        $storiesInSprint = $epic->userstories->filter(function($story) use ($sprint) {
                                            return $story->sprints->contains('sprint_id', $sprint->sprint_id);
                                        });
                                        $count = $storiesInSprint->count();

                                        // Compter les tâches par état (null => première colonne)
                                        $statesCounts = [];
                                        $firstId = $firstStateId ?? ($states->first()->state_id ?? null);
                                        foreach($states as $state) {
                                            $statesCounts[$state->name] = $storiesInSprint->filter(function($story) use ($sprint, $state, $firstId) {
                                                $pivot = $story->sprints->where('sprint_id', $sprint->sprint_id)->first()?->pivot;
                                                $pivotState = $pivot ? ($pivot->state_id ?? $firstId) : null;
                                                return $pivotState === $state->state_id;
                                            })->count();
                                        }
                                    @endphp

                                    <div class="bg-gray-50 rounded p-2 text-center border border-gray-200">
                                        <div class="text-xs font-semibold text-gray-700 mb-1">{{ $sprint->name }}</div>
                                        <div class="text-lg font-bold text-blue-600">{{ $count }}</div>
                                        @if($count > 0)
                                            <div class="text-xs text-gray-500 mt-1">
                                                @foreach($statesCounts as $stateName => $stateCount)
                                                    @if($stateCount > 0)
                                                        <div>{{ $stateName }}: {{ $stateCount }}</div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                            <p class="text-gray-500">Aucune epic créée pour ce projet.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Vue d'ensemble --}}
                <div class="mt-12 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 shadow-md">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Vue d'ensemble du projet</h3>
                    <div class="grid grid-cols-4 gap-4">
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $sprints->count() }}</div>
                            <div class="text-sm text-gray-600 mt-1">Sprints</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-purple-600">{{ $epics->count() }}</div>
                            <div class="text-sm text-gray-600 mt-1">Epics</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-green-600">{{ $epics->sum(fn($e) => $e->userstories->count()) }}</div>
                            <div class="text-sm text-gray-600 mt-1">User Stories</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            @php
                                $totalStories = $epics->sum(fn($e) => $e->userstories->count());
                                $avgProgress = $totalStories > 0 ? round($epics->sum('progress') / $epics->count()) : 0;
                            @endphp
                            <div class="text-3xl font-bold text-orange-600">{{ $avgProgress }}%</div>
                            <div class="text-sm text-gray-600 mt-1">Progression moyenne</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
