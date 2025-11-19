<div>
    <div class="mb-4">
        <input
            type="text"
            wire:model.live="search"
            placeholder="Rechercher un projet..."
            class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
    </div>

    <p>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200" type="button" wire:click="$set('project_form', 'create')">Add new</button>
        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['form.project_id'];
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
    <ul class="space-y-2 m-2">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li wire:key="<?php echo e($project->project_id); ?>" class="border p-2 hover:bg-gray-100 cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-center text-xl">
                        <a href="<?php echo e(route('projects.kanban', $project->project_id)); ?>" class="text-blue-700 hover:underline">
                            <?php echo e($project->title); ?>

                        </a>
                    </h3>
                    <div>
                        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                wire:click="editProject(<?php echo e($project->project_id); ?>)">
                            Edit
                        </button>
                        <button class="border bg-gray-50 text-blue-900 font-semibold rounded m-3 p-2 hover:bg-gray-200"
                                wire:click="delete(<?php echo e($project->project_id); ?>)">
                            Delete
                        </button>
                    </div>
                </div>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </ul>

    <!--[if BLOCK]><![endif]--><?php if($project_form): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center" wire:click.self="$set('project_form', null)">
            <div class="bg-white p-5 relative max-w-xl w-full">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600" wire:click="$set('project_form', null)">✕</button>
                <!--[if BLOCK]><![endif]--><?php if($project_form == 'create'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('project.create', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-1031867824-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                <?php elseif($project_form == 'edit'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('project.edit', ['projectId' => $editingProjectId]);

$__html = app('livewire')->mount($__name, $__params, 'edit-project-' . $editingProjectId, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/listing.blade.php ENDPATH**/ ?>