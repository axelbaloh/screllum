<div>
    <ul class="flex flex-nowrap gap-4">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $epics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $epic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $matchEpic = !empty($search) && stripos($epic->name, $search) !== false;
            ?>
            <li class="border p-2 rounded flex flex-col p-4 relative flex-shrink-0 <?php echo e($matchEpic ? 'ring-4 ring-green-400' : ''); ?>" style="background-color: <?php echo e($epic->color ?? '#f9fafb'); ?>; width: 300px;">
                <p class="font-semibold text-center mb-3"><?php echo e($epic->name); ?></p>
                <div class="flex gap-1 justify-center items-center mb-3">
                    <button wire:click="viewEpicDetail(<?php echo e($epic->epic_id); ?>)" class="border bg-gray-100 rounded p-1 hover:bg-gray-200">Detail</button>
                    <!--[if BLOCK]><![endif]--><?php if($canCreateUserstory): ?>
                        <button wire:click="createUserstory(<?php echo e($epic->epic_id); ?>)" class="border bg-gray-100 rounded p-1 hover:bg-gray-200">Nouvelle Userstory</button>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <!--[if BLOCK]><![endif]--><?php if($canManageEpic): ?>
                        <div class="relative">
                            <button wire:click="toggleDropdown(<?php echo e($epic->epic_id); ?>)" class="border bg-gray-100 rounded px-2 hover:bg-gray-200">...</button>
                            <!--[if BLOCK]><![endif]--><?php if($openDropdownEpicId === $epic->epic_id): ?>
                                <div class="absolute right-0 mt-1 w-48 bg-white border rounded-lg shadow-lg z-10">
                                    <button wire:click="editEpic(<?php echo e($epic->epic_id); ?>)" class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded-t-lg">Modifier
                                    </button>
                                    <button wire:click="deleteEpic(<?php echo e($epic->epic_id); ?>)" class="block w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 rounded-b-lg">Supprimer</button>
                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                <div class="pl-2 mt-2 bg-gray-50 rounded">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('userstory.listing', ['epic' => $epic,'search' => $search]);

$__html = app('livewire')->mount($__name, $__params, 'userstory-listing-' . $epic->epic_id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </ul>

    
    <!--[if BLOCK]><![endif]--><?php if($showEpicForm == 'edit'): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showEpicForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicForm', null)">✕</button>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('epic.edit', ['epicId' => $editingEpicId]);

$__html = app('livewire')->mount($__name, $__params, 'edit-epic-' . $editingEpicId, $__slots ?? [], get_defined_vars());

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

    
    <!--[if BLOCK]><![endif]--><?php if($showEpicDetail && $selectedEpic): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center" wire:click.self="$set('showEpicDetail', false)">
            <div class="bg-white p-6 relative max-w-2xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showEpicDetail', false)">✕</button>

                <h2 class="text-2xl font-bold mb-4"><?php echo e($selectedEpic->name); ?></h2>

                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-700">Description</h3>
                        <p class="text-gray-600"><?php echo e($selectedEpic->description ?? 'Aucune description'); ?></p>
                    </div>

                    <!--[if BLOCK]><![endif]--><?php if($selectedEpic->color): ?>
                        <div>
                            <h3 class="font-semibold text-gray-700">Couleur</h3>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded border" style="background-color: <?php echo e($selectedEpic->color); ?>"></div>
                                <span class="text-gray-600"><?php echo e($selectedEpic->color); ?></span>
                            </div>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">User Stories (<?php echo e($selectedEpic->userstories->count()); ?>)</h3>
                        <!--[if BLOCK]><![endif]--><?php if($selectedEpic->userstories->count() > 0): ?>
                            <ul class="space-y-1">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $selectedEpic->userstories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="text-gray-600">• <?php echo e($story->name); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </ul>
                        <?php else: ?>
                            <p class="text-gray-500 italic">Aucune user story</p>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    
    <!--[if BLOCK]><![endif]--><?php if($showUserstoryForm): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center" wire:click.self="$set('showUserstoryForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryForm', null)">✕</button>
                <!--[if BLOCK]><![endif]--><?php if($showUserstoryForm == 'create'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('userstory.create', ['epicId' => $editingUserstoryEpicId]);

$__html = app('livewire')->mount($__name, $__params, 'create-userstory-' . $editingUserstoryEpicId, $__slots ?? [], get_defined_vars());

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
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/epic/listing.blade.php ENDPATH**/ ?>