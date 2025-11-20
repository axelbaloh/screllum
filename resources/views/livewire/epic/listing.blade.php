<div>
    <ul class="flex flex-nowrap gap-4">
        @foreach ($epics as $epic)
            @php
                $matchEpic = !empty($search) && stripos($epic->name, $search) !== false;
            @endphp
            <li class="border p-2 rounded flex flex-col p-4 relative flex-shrink-0 {{ $matchEpic ? 'ring-4 ring-green-400' : '' }}" style="background-color: {{ $epic->color ?? '#f9fafb' }}; width: 300px;">
                <p class="font-semibold text-center mb-3">{{ $epic->name }}</p>
                <div class="flex gap-1 justify-center items-center mb-3">
                    <button wire:click="viewEpicDetail({{ $epic->epic_id }})" class="border bg-gray-100 rounded p-1 hover:bg-gray-200">Detail</button>
                    @if($canCreateUserstory)
                        <button wire:click="createUserstory({{ $epic->epic_id }})" class="border bg-gray-100 rounded p-1 hover:bg-gray-200">Nouvelle Userstory</button>
                    @endif
                    @if($canManageEpic)
                        <div class="relative">
                            <button wire:click="toggleDropdown({{ $epic->epic_id }})" class="border bg-gray-100 rounded px-2 hover:bg-gray-200">...</button>
                            @if ($openDropdownEpicId === $epic->epic_id)
                                <div class="absolute right-0 mt-1 w-48 bg-white border rounded-lg shadow-lg z-10">
                                    <button wire:click="editEpic({{ $epic->epic_id }})" class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded-t-lg">Modifier
                                    </button>
                                    <button wire:click="deleteEpic({{ $epic->epic_id }})" class="border bg-red-600 text-white font-semibold rounded m-3 p-2 hover:bg-red-700">Supprimer</button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="pl-2 mt-2 bg-gray-50 rounded">
                    <livewire:userstory.listing :epic="$epic" :search="$search" :key="'userstory-listing-' . $epic->epic_id" />
                </div>
            </li>
        @endforeach
    </ul>

    {{-- Epic Form (Edit only) --}}
    @if ($showEpicForm == 'edit')
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showEpicForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicForm', null)">✕</button>
                <livewire:epic.edit :epicId="$editingEpicId" :key="'edit-epic-' . $editingEpicId" />
            </div>
        </div>
    @endif

    {{-- Epic Detail --}}
    @if ($showEpicDetail && $selectedEpic)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showEpicDetail', false)">
            <div class="bg-white p-6 relative max-w-2xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicDetail', false)">✕</button>
                <h2 class="text-2xl font-bold mb-4">{{ $selectedEpic->name }}</h2>

                <div class="space-y-4">
                <div>
                    <h3 class="font-semibold text-gray-700">Description</h3>
                    <p class="text-gray-600">{{ $selectedEpic->description ?? 'Aucune description' }}</p>
                </div>

                @if($selectedEpic->color)
                    <div>
                        <h3 class="font-semibold text-gray-700">Couleur</h3>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded border" style="background-color: {{ $selectedEpic->color }}"></div>
                            <span class="text-gray-600">{{ $selectedEpic->color }}</span>
                        </div>
                    </div>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">User Stories ({{ $selectedEpic->userstories->count() }})</h3>
                    @if($selectedEpic->userstories->isNotEmpty())
                        <ul class="space-y-1">
                            @foreach($selectedEpic->userstories as $story)
                                <li class="text-gray-600">• {{ $story->name }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">Aucune user story</p>
                    @endif
                </div>
                <div class="pt-4 border-t">
                    <livewire:comment.listing :epicId="$selectedEpic->epic_id" :key="'detail-epic-comments-' . $selectedEpic->epic_id" />
                </div>
            </div>
        </div>
    @endif

    {{-- Userstory Form --}}
    @if ($showUserstoryForm)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showUserstoryForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryForm', null)">✕</button>
                <livewire:userstory.create :epicId="$editingUserstoryEpicId" :key="'create-userstory-' . $editingUserstoryEpicId" />
            </div>
        </div>
    @endif

</div>
