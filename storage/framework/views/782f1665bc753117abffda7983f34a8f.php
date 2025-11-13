

<div class="flex flex-col">

    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2">
        <h2 class="text-3xl text-gray-50 m-1 flex-grow"><?php echo e($project->title); ?></h2>
        <!--[if BLOCK]><![endif]--><?php if($canCreateEpic): ?>
            <button wire:click="createEpic" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouvelle Epic</button>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        <!--[if BLOCK]><![endif]--><?php if($canCreateSprint): ?>
            <button wire:click="createSprint" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Nouveau Sprint</button>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        <button wire:click="openShareModal" class="border bg-gray-50 text-blue-900 font-semibold rounded px-4 py-2 hover:bg-gray-200">Partager</button>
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
            <div class="flex gap-8 items-start">
                
                <div class="flex-shrink-0 overflow-x-auto">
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

                
                <div class="flex-shrink-0">
                    <div class="space-y-4 flex gap-8">
                        <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="border p-3 bg-gray-500 rounded relative" style="width: 900px;">
                                <div class="flex items-center justify-between mb-2">
                                    <strong class="text-lg text-gray-50"><?php echo e($sprint->name); ?></strong>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-600"><?php echo e(optional($sprint->start_date)->format('d/m/Y')); ?> → <?php echo e(optional($sprint->end_date)->format('d/m/Y')); ?></span>
                                        <!--[if BLOCK]><![endif]--><?php if($canManageSprint): ?>
                                            <div class="relative">
                                                <button wire:click="toggleSprintDropdown(<?php echo e($sprint->sprint_id); ?>)" class="border bg-gray-100 rounded px-2 py-1 hover:bg-gray-200">...</button>
                                                <!--[if BLOCK]><![endif]--><?php if($openDropdownSprintId === $sprint->sprint_id): ?>
                                                    <div class="absolute right-0 mt-1 w-48 bg-white border rounded-lg shadow-lg z-10">
                                                        <button wire:click="editSprint(<?php echo e($sprint->sprint_id); ?>)" class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded-t-lg">Modifier</button>
                                                        <button wire:click="deleteSprint(<?php echo e($sprint->sprint_id); ?>)" class="block w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 rounded-b-lg">Supprimer</button>
                                                    </div>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                            </div>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                </div>
                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sprint.board', ['sprint' => $sprint]);

$__html = app('livewire')->mount($__name, $__params, 'sprint-board-' . $sprint->sprint_id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-sm text-gray-600">Aucun sprint pour ce projet.</div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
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

    
    <!--[if BLOCK]><![endif]--><?php if($showSprintForm): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showSprintForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showSprintForm', null)">✕</button>
                <!--[if BLOCK]><![endif]--><?php if($showSprintForm == 'create'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sprint.create', ['projectId' => $project->project_id]);

$__html = app('livewire')->mount($__name, $__params, 'create-sprint', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                <?php elseif($showSprintForm == 'edit'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sprint.edit', ['sprintId' => $editingSprintId]);

$__html = app('livewire')->mount($__name, $__params, 'edit-sprint-' . $editingSprintId, $__slots ?? [], get_defined_vars());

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

    
    <!--[if BLOCK]><![endif]--><?php if($showShareModal): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="closeShareModal">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('project.share', ['project' => $project]);

$__html = app('livewire')->mount($__name, $__params, 'share-project-' . $project->project_id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/kanban.blade.php ENDPATH**/ ?>