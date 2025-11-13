<div class="mt-2">
    <div class="grid grid-cols-3 gap-3">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white border rounded p-2">
                <div class="font-semibold mb-2 flex items-center justify-between">
                    <span class="text-gray-50"><?php echo e(ucfirst($state->name)); ?></span>
                    <span class="text-xs text-gray-50"><?php echo e(count($grouped[$state->state_id] ?? [])); ?></span>
                </div>
                <div class="space-y-2 min-h-24 p-1 rounded">
                    <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $grouped[$state->state_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $us): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border rounded p-2 bg-gray-50"
                            wire:key="us-<?php echo e($us->story_id); ?>-state-<?php echo e($us->pivot->state_id ?? 'null'); ?>">
                            <div class="flex items-center justify-between mb-1">
                                <div class="truncate mr-2"><?php echo e($us->name); ?></div>
                                <div>
                                <select class="text-sm border rounded px-1 py-0.5" wire:change="moveStory(<?php echo e($us->story_id); ?>, $event.target.value)">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt->state_id); ?>" <?php if(($us->pivot->state_id ?? null) === $opt->state_id): echo 'selected'; endif; ?>>
                                            <?php echo e(ucfirst($opt->name)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                </div>
                            </div>
                            <!--[if BLOCK]><![endif]--><?php if($us->epic): ?>
                                <div class="flex items-center gap-1 text-xs text-gray-600 mt-1">
                                    <!--[if BLOCK]><![endif]--><?php if($us->epic->color): ?>
                                        <span class="inline-block w-3 h-3 rounded-full" style="background-color: <?php echo e($us->epic->color); ?>"></span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <span class="truncate"><?php echo e($us->epic->name); ?></span>
                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-sm text-gray-500">Aucune userstory</div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/sprint/board.blade.php ENDPATH**/ ?>