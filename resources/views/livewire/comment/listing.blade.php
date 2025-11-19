<div>
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold">Commentaires</h3>
        @if($canCreateComment)
            <button
                wire:click="createComment"
                class="border bg-blue-500 text-white rounded px-3 py-1 hover:bg-blue-600"
            >
                Ajouter un commentaire
            </button>
        @endif
    </div>

    {{-- Liste des commentaires --}}
    <div class="space-y-3">
        @forelse ($comments as $comment)
            <div class="border rounded p-3 bg-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <span class="font-semibold text-sm">{{ $comment->user->firstname }} {{ $comment->user->name }}</span>
                        <span class="text-xs text-gray-500 ml-2">
                            {{ $comment->updated_at->diffForHumans() }}
                            @if($comment->updated_at->ne($comment->created_at))
                                <span class="italic">(modifié)</span>
                            @endif
                        </span>
                    </div>

                    @if($comment->user_id === auth()->id())
                        <div class="relative">
                            <button
                                wire:click="toggleDropdown({{ $comment->comment_id }})"
                                class="text-gray-600 hover:text-gray-900 px-2"
                            >
                                ⋮
                            </button>
                            @if ($openDropdownCommentId === $comment->comment_id)
                                <div class="absolute right-0 mt-1 w-32 bg-white border rounded-lg shadow-lg z-10">
                                    <button
                                        wire:click="editComment({{ $comment->comment_id }})"
                                        class="block w-full text-left px-3 py-2 hover:bg-gray-100 rounded-t-lg text-sm"
                                    >
                                        Modifier
                                    </button>
                                    <button
                                        wire:click="deleteComment({{ $comment->comment_id }})"
                                        class="block w-full text-left px-3 py-2 hover:bg-red-50 text-red-600 rounded-b-lg text-sm"
                                    >
                                        Supprimer
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                <p class="text-sm text-gray-700">{{ $comment->content }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-500 italic">Aucun commentaire pour le moment.</p>
        @endforelse
    </div>

    {{-- Modal Create --}}
    @if ($showCommentForm === 'create')
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showCommentForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showCommentForm', null)">✕</button>
                <livewire:comment.create :epicId="$epicId" :storyId="$storyId" :key="'create-comment'" />
            </div>
        </div>
    @endif

    {{-- Modal Edit --}}
    @if ($showCommentForm === 'edit')
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showCommentForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showCommentForm', null)">✕</button>
                <livewire:comment.edit :commentId="$editingCommentId" :key="'edit-comment-' . $editingCommentId" />
            </div>
        </div>
    @endif
</div>
