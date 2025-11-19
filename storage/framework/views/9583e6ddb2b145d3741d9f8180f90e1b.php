<div>
    <h1 class="text-2xl font-bold mb-4">Nouvelle User Story</h1>

    <form class="space-y-4" wire:submit="create">
        <p>
            <label class="block text-sm font-medium mb-1">Nom</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="US01 - Nom de la user story" wire:model="form.name" required>
            <span class="text-xs text-gray-500">Format requis : USXX - nom (ex: US01 - Connexion utilisateur)</span>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="text-red-500 block text-sm"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </p>
        <p>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea class="border rounded px-3 py-2 w-full" placeholder="Description" wire:model="form.description" rows="3" required></textarea>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="text-red-500 block text-sm"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </p>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Sprints (sélection multiple)</label>
                <div class="border rounded px-3 py-2 space-y-2 max-h-40 overflow-y-auto">
                    <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                            <input type="checkbox" wire:model="assign_sprint_ids" value="<?php echo e($s->sprint_id); ?>" class="rounded">
                            <span class="text-sm"><?php echo e($s->name); ?></span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-gray-400">Aucun sprint disponible</p>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">État dans les sprints</label>
                <select class="border rounded px-3 py-2 w-full" wire:model="assign_state_id">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st->state_id); ?>"><?php echo e(ucfirst($st->name)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </select>
            </div>
        </div>

        <button class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600" type="submit">Créer</button>
    </form>
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/userstory/create.blade.php ENDPATH**/ ?>