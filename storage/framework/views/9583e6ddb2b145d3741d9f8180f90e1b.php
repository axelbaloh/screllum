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
        <button class="border bg-blue-500 text-white font-semibold rounded px-4 py-2 hover:bg-blue-600" type="submit">Créer</button>
    </form>
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/userstory/create.blade.php ENDPATH**/ ?>