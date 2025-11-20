<div x-data="{ show: true }"
     @close-share-modal.window="show = false"
     x-show="show"
     x-transition>
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto" @click.stop>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Partager le projet : {{ $project->title }}</h3>
            <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>

        @if ($successMessage)
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ $successMessage }}
            </div>
        @endif

        @if ($errorMessage)
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errorMessage }}
            </div>
        @endif

        <div class="space-y-4">
            {{-- Recherche utilisateur --}}
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher un utilisateur</label>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="searchTerm"
                    placeholder="Nom, prénom ou email..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                {{-- Liste déroulante des résultats --}}
                @if (count($users) > 0)
                    <div class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                        @foreach ($users as $user)
                            <button
                                wire:click="selectUser({{ $user->id }})"
                                class="w-full text-left px-4 py-2 hover:bg-blue-50 border-b last:border-b-0"
                            >
                                <div class="font-medium">{{ $user->firstname }} {{ $user->name }}</div>
                                <div class="text-sm text-gray-600">{{ $user->email }}</div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sélection du rôle --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                <select
                    wire:model.live="selectedRoleId"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Sélectionner un rôle...</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->role_id }}">{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Boutons d'action --}}
            <div class="flex justify-end gap-2 pt-4">
                <button
                    wire:click="closeModal"
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100"
                    wire:loading.attr="disabled"
                >
                    Annuler
                </button>
                {{-- Debug (temporaire) --}}

                <button
                    type="button"
                    wire:click.prevent="shareProject"
                    @disabled(!$selectedUserId || !$selectedRoleId)
                    class="px-4 py-2 rounded-lg flex items-center gap-2 transition-colors
                           {{ ($selectedUserId && $selectedRoleId) ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-blue-600 text-white opacity-50 cursor-not-allowed' }}"
                >
                    <span wire:loading.remove>Partager</span>
                    <span wire:loading>Ajout en cours...</span>
                    <svg wire:loading class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
