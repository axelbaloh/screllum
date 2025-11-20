<div>
    <ul class="m-1 text-sm flex flex-col justify-center items-center">
        @forelse ($userstories as $story)
            @php
                $matchStory = !empty($search) && stripos($story->name, $search) !== false;
            @endphp
            <li>
                <button
                    wire:click="viewUserstoryDetail({{ $story->story_id }})"
                    class="border bg-blue-900 text-gray-50 font-semibold rounded m-3 p-2 hover:bg-gray-700 {{ $matchStory ? 'ring-4 ring-green-400' : '' }}">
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
                <div class="flex gap-2 mb-4">
                    @if($canCreateComment)
                        <button wire:click="commentStory({{ $selectedUserstory->story_id }})" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                            Commenter
                        </button>
                    @elseif($canManageUserstory)
                        <button wire:click="editUserstory({{ $selectedUserstory->story_id }})" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                            Modifier
                        </button>
                        <button wire:click="deleteUserstory({{ $selectedUserstory->story_id }})" class="border bg-red-600 text-white font-semibold rounded m-3 p-2 hover:bg-red-700">
                            Supprimer
                        </button>
                    @endif
                </div>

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

                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Membres assignés</h3>
                        
                        {{-- Liste des membres déjà assignés (lecture seule pour tous) --}}
                        @if($selectedUserstory->users->count() > 0)
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach($selectedUserstory->users as $user)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                        {{ $user->firstname }} {{ $user->name }}
                                        @if($canAssignUsers)
                                            <button wire:click="toggleUserAssignment({{ $user->id }})" class="text-blue-600 hover:text-blue-800 font-bold">
                                                ×
                                            </button>
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic text-sm mb-3">Aucun membre assigné</p>
                        @endif

                        @if($canAssignUsers)
                            {{-- Formulaire d'assignation (masqué pour commentateurs) --}}
                            @if($assignmentError)
                                <p class="text-red-600 text-xs mb-2">{{ $assignmentError }}</p>
                            @endif

                            <div class="relative">
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="searchUserTerm"
                                    placeholder="Rechercher un membre du projet..."
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                >

                                {{-- Liste déroulante des résultats --}}
                                @if (count($searchResults) > 0)
                                    <div class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                        @foreach ($searchResults as $user)
                                            <button
                                                wire:click="toggleUserAssignment({{ $user->id }})"
                                                class="w-full text-left px-4 py-2 hover:bg-blue-50 border-b last:border-b-0 flex items-center justify-between"
                                            >
                                                <div>
                                                    <div class="font-medium text-sm">{{ $user->firstname }} {{ $user->name }}</div>
                                                    <div class="text-xs text-gray-600">{{ $user->email }}</div>
                                                </div>
                                                @if(in_array($user->id, $assignedUsers))
                                                    <span class="text-green-600 text-sm">✓ Assigné</span>
                                                @else
                                                    <span class="text-gray-400 text-sm">+ Assigner</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="pt-4 border-t">
                        <livewire:comment.listing :storyId="$selectedUserstory->story_id" :key="'detail-story-comments-' . $selectedUserstory->story_id" />
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Comment Modal for Userstory --}}
    @if($showCommentStoryModal && $commentStoryId)
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showCommentStoryModal', false)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showCommentStoryModal', false)">✕</button>
                <livewire:comment.listing :storyId="$commentStoryId" :key="'story-comment-listing-' . $commentStoryId" />
            </div>
        </div>
    @endif
</div>
