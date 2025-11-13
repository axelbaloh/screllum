

<div class="flex flex-col">

    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2">
        <h2 class="text-3xl text-gray-50 m-1 flex-grow"><?php echo e($project->title); ?></h2>
        <button wire:click="createEpic" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouvelle Epic</button>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouveau Sprint</button>
        <button class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Partager</button>
    </div>

    <div class="flex">
        
        <aside class="w-64 flex flex-col bg-blue-900 p-4 h-screen overflow-hidden">
            <h3 class="text-lg font-semibold mb-4 text-gray-50">Navigation</h3>
            <nav class="space-y-2">
                <a href="<?php echo e(route('projects')); ?>" class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📋 Liste des projets
                </a>
                <a href="<?php echo e(route('projects.kanban', $project->project_id)); ?>"
                    class="block px-4 py-2 rounded bg-blue-500 text-white">
                    📊 Kanban - <?php echo e($project->title); ?>

                </a>
            </nav>
        </aside>

        
        <div class="flex-1 p-6 overflow-x-auto">
            <div class="grid grid-cols-2 gap-8">
                
                <div>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('epic.listing', ['project' => $project]);

$__html = app('livewire')->mount($__name, $__params, 'epic-listing-' . $project->project_id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>

                
                <div>
                    <ul class="space-y-2">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="border p-2 bg-gray-50 rounded">
                                <strong><?php echo e($sprint->name); ?></strong>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </ul>
                </div>
            </div>
        </div>
    </div>

    
    <!--[if BLOCK]><![endif]--><?php if($showEpicForm == 'create'): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showEpicForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicForm', null)">✕</button>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('epic.create', ['projectId' => $project->project_id]);

$__html = app('livewire')->mount($__name, $__params, 'create-epic', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/kanban.blade.php ENDPATH**/ ?>