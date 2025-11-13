<?php if (isset($component)) { $__componentOriginal8ca29c3eacb33ad7673b6218aa634f65 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca29c3eacb33ad7673b6218aa634f65 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout.base','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.base'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="p-6 space-y-8">
        <h2 class="text-3xl font-bold"><?php echo e($project->title); ?> – Kanban</h2>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('project.kanban', ['project' => $project]);

$__html = app('livewire')->mount($__name, $__params, 'lw-3144496916-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca29c3eacb33ad7673b6218aa634f65)): ?>
<?php $attributes = $__attributesOriginal8ca29c3eacb33ad7673b6218aa634f65; ?>
<?php unset($__attributesOriginal8ca29c3eacb33ad7673b6218aa634f65); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca29c3eacb33ad7673b6218aa634f65)): ?>
<?php $component = $__componentOriginal8ca29c3eacb33ad7673b6218aa634f65; ?>
<?php unset($__componentOriginal8ca29c3eacb33ad7673b6218aa634f65); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/kanban.blade.php ENDPATH**/ ?>