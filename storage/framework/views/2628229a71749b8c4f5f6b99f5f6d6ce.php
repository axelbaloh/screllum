<div>
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Partager le projet : <?php echo e($project->title); ?></h3>
            <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>

        <!--[if BLOCK]><![endif]--><?php if($successMessage): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e($successMessage); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!--[if BLOCK]><![endif]--><?php if($errorMessage): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo e($errorMessage); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <div class="space-y-4">
            
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher un utilisateur</label>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="searchTerm"
                    placeholder="Nom, prénom ou email..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                
                <!--[if BLOCK]><![endif]--><?php if(count($users) > 0): ?>
                    <div class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button
                                wire:click="selectUser(<?php echo e($user->id); ?>)"
                                class="w-full text-left px-4 py-2 hover:bg-blue-50 border-b last:border-b-0"
                            >
                                <div class="font-medium"><?php echo e($user->firstname); ?> <?php echo e($user->name); ?></div>
                                <div class="text-sm text-gray-600"><?php echo e($user->email); ?></div>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                <select
                    wire:model="selectedRoleId"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Sélectionner un rôle...</option>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($role->role_id); ?>"><?php echo e(ucfirst($role->name)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </select>
            </div>

            
            <div class="flex justify-end gap-2 pt-4">
                <button
                    wire:click="closeModal"
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100"
                    wire:loading.attr="disabled"
                >
                    Annuler
                </button>
                <button
                    wire:click="shareProject"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                    <?php echo e((!$selectedUserId || !$selectedRoleId) ? 'disabled' : ''); ?>

                    wire:loading.attr="disabled"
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
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/share.blade.php ENDPATH**/ ?>