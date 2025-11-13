<div>
    <h1 class="text-2xl">Edit project</h1>

    <form class="space-y-2" wire:submit="edit">
        <p>
            <input class="border" type="text" placeholder="TItle" wire:model="form.title" value="<?php echo e(old('form.title')); ?>" required>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="text-red-500 block"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </p>
        <p>
            <textarea class="border" type="text" placeholder="Description" wire:model="form.description"><?php echo e(old('form.description')); ?></textarea>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="text-red-500 block"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </p>
        <button class="border" type="submit">save</button>
    </form>
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/edit.blade.php ENDPATH**/ ?>