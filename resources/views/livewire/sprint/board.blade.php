
<div class="mt-2">
    <div class="grid grid-cols-3 gap-3 mb-2">
        @foreach ($states as $state)
            <div class="text-center font-bold text-lg text-gray-50">{{ ucfirst($state->name) }}</div>
        @endforeach
    </div>
    <div class="grid grid-cols-3 gap-3">
        @foreach ($states as $state)
            <div class="bg-white border rounded p-2">
                <div class="font-semibold mb-2 flex items-center justify-between">
                    <span class="text-gray-700">{{ ucfirst($state->name) }}</span>
                    <span class="text-xs text-gray-600">{{ count($grouped[$state->state_id] ?? []) }}</span>
                </div>
                <div class="space-y-2 min-h-24 p-1 rounded">
                    @forelse ($grouped[$state->state_id] as $us)
                        <div class="border rounded p-2 bg-gray-50"
                            wire:key="us-{{ $us->story_id }}-state-{{ $us->pivot->state_id ?? 'null' }}">
                            <div class="flex items-center justify-between mb-1">
                                <div class="truncate mr-2">{{ $us->name }}</div>
                                <div>
                                    @if($canChangeState)
                                        <select class="text-sm border rounded px-1 py-0.5" wire:change="moveStory({{ $us->story_id }}, $event.target.value)">
                                            @foreach ($states as $opt)
                                                <option value="{{ $opt->state_id }}" @selected(($us->pivot->state_id ?? null) === $opt->state_id)>
                                                    {{ ucfirst($opt->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @php
                                            $currentStateId = $us->pivot->state_id ?? optional($states->first())->state_id;
                                            $currentStateName = optional($states->firstWhere('state_id', $currentStateId))->name ?? 'N/A';
                                        @endphp
                                        <span class="text-xs text-gray-500 bg-gray-100 border rounded px-2 py-1">{{ ucfirst($currentStateName) }}</span>
                                    @endif
                                </div>
                            </div>
                            @if($us->epic)
                                <div class="flex items-center gap-1 text-xs text-gray-600 mt-1">
                                    @if($us->epic->color)
                                        <span class="inline-block w-3 h-3 rounded-full" style="background-color: {{ $us->epic->color }}"></span>
                                    @endif
                                    <span class="truncate">{{ $us->epic->name }}</span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">Aucune userstory</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
