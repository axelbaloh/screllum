<div>
    <ul class="m-1 text-sm flex flex-col justify-center items-center">
        <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $userstories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li>
                <button wire:click="viewUserstoryDetail(<?php echo e($story->story_id); ?>)" class="border bg-blue-900 text-gray-50 font-semibold rounded m-3 p-2 hover:bg-gray-700">
                    <?php echo e($story->name); ?>

                </button>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li class="text-xs text-gray-500 italic">Aucune user story</li>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </ul>

    
    <!--[if BLOCK]><![endif]--><?php if($showUserstoryForm): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showUserstoryForm', null)">
            <div class="bg-white p-5 relative max-w-xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryForm', null)">✕</button>
                <!--[if BLOCK]><![endif]--><?php if($showUserstoryForm == 'create'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('userstory.create', ['epicId' => $epic->epic_id]);

$__html = app('livewire')->mount($__name, $__params, 'create-userstory-' . $epic->epic_id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                <?php elseif($showUserstoryForm == 'edit'): ?>
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('userstory.edit', ['storyId' => $editingStoryId]);

$__html = app('livewire')->mount($__name, $__params, 'edit-userstory-' . $editingStoryId, $__slots ?? [], get_defined_vars());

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

    
    <!--[if BLOCK]><![endif]--><?php if($showUserstoryDetail && $selectedUserstory): ?>
        <div class="fixed top-0 left-0 w-screen h-screen bg-black/50 flex items-center justify-center z-30" wire:click.self="$set('showUserstoryDetail', false)">
            <div class="bg-white p-6 relative max-w-2xl w-full rounded-lg">
                <!-- Close button -->
                <button type="button" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" wire:click="$set('showUserstoryDetail', false)">✕</button>

                <h2 class="text-2xl font-bold mb-4"><?php echo e($selectedUserstory->name); ?></h2>

                <!-- Action buttons -->
                <div class="flex gap-2 mb-4">
                    <button wire:click="editUserstory(<?php echo e($selectedUserstory->story_id); ?>)" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Modifier
                    </button>
                    <button wire:click="deleteUserstory(<?php echo e($selectedUserstory->story_id); ?>)" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Supprimer
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-700">Description</h3>
                        <p class="text-gray-600"><?php echo e($selectedUserstory->description ?? 'Aucune description'); ?></p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-700">Epic</h3>
                        <p class="text-gray-600"><?php echo e($selectedUserstory->epic->name); ?></p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Sprints (<?php echo e($selectedUserstory->sprints->count()); ?>)</h3>
                        <!--[if BLOCK]><![endif]--><?php if($selectedUserstory->sprints->count() > 0): ?>
                            <ul class="space-y-1">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $selectedUserstory->sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="text-gray-600">• <?php echo e($sprint->name); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </ul>
                        <?php else: ?>
                            <p class="text-gray-500 italic">Aucun sprint</p>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/userstory/listing.blade.php ENDPATH**/ ?>