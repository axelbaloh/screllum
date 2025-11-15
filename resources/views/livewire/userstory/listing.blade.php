<div>
    <ul class="m-1 text-sm flex flex-col justify-center items-center">
        @forelse ($userstories as $story)
            <li>
                <button wire:click="viewUserstoryDetail({{ $story->story_id }})" class="border bg-blue-900 text-gray-50 font-semibold rounded m-3 p-2 hover:bg-gray-700">
                    {{ $story->name }}
                </button>
            </li>
        @empty
            <li class="text-xs text-gray-500 italic">Aucune user story</li>
        @endforelse
    </ul>

    {{-- Userstory Form --}}
    @if ($showUserstoryForm)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showUserstoryForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryForm', null)">✕</button>
                @if ($showUserstoryForm == 'create')
                    <livewire:userstory.create :epicId="$epic->epic_id" :key="'create-userstory-' . $epic->epic_id" />
                @elseif($showUserstoryForm == 'edit')
                    <livewire:userstory.edit :storyId="$editingStoryId" :key="'edit-userstory-' . $editingStoryId" />
                @endif
            </div>
        </div>
    @endif

    {{-- Userstory Detail --}}
    @if ($showUserstoryDetail && $selectedUserstory)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showUserstoryDetail', false)">
            <div class="bg-white p-6 relative max-w-2xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryDetail', false)">✕</button>

                <h2 class="text-2xl font-bold mb-4">{{ $selectedUserstory->name }}</h2>

                <!-- Action buttons -->
                @if($canManageUserstory)
                    <div class="flex gap-2 mb-4">
                        <button wire:click="editUserstory({{ $selectedUserstory->story_id }})" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                            Modifier
                        </button>
                        <button wire:click="deleteUserstory({{ $selectedUserstory->story_id }})" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                            Supprimer
                        </button>
                    </div>
                @endif

                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-700">Description</h3>
                        <p class="text-gray-600">{{ $selectedUserstory->description ?? 'Aucune description' }}</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-700">Epic</h3>
                        <p class="text-gray-600">{{ $selectedUserstory->epic->name }}</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Sprints ({{ $selectedUserstory->sprints->count() }})</h3>
                        @if($selectedUserstory->sprints->count() > 0)
                            <ul class="space-y-1">
                                @foreach($selectedUserstory->sprints as $sprint)
                                    <li class="text-gray-600">• {{ $sprint->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic">Aucun sprint</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
