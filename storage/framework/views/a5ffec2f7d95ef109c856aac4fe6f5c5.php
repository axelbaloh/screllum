<div>
    <h1 class="text-2xl font-bold mb-4">Nouveau Sprint</h1>

    <form class="space-y-4" wire:submit="create">
        <p>
            <label class="block text-sm font-medium mb-1">Nom du sprint</label>
            <input class="border rounded px-3 py-2 w-full" type="text" placeholder="Sprint 1" wire:model="form.name" required>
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
            <label class="block text-sm font-medium mb-1">Date de commencement</label>
            <input class="border rounded px-3 py-2 w-full" type="date" wire:model.live="form.start_date" required>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.start_date'];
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
            <label class="block text-sm font-medium mb-1">Date de fin</label>
            <input class="border rounded px-3 py-2 w-full bg-gray-100 text-gray-600" type="date" wire:model="form.end_date" readonly disabled>
            <span class="text-xs text-gray-500">Calculée automatiquement (7 jours après le début)</span>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.end_date'];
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
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/sprint/create.blade.php ENDPATH**/ ?>