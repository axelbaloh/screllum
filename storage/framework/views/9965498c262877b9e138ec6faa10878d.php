<div class="flex flex-col h-screen">
    
    <div id="banderole-projet" class="flex items-center gap-3 bg-blue-900 border-y-5 border-gray-50 p-2">
        <h2 class="text-3xl text-gray-50 m-1"><?php echo e($project->title); ?> - Roadmap</h2>
        <input
            type="text"
            wire:model.live="search"
            placeholder="Rechercher epic ou userstory..."
            class="flex-grow border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-white"
        />
    </div>

    <div class="flex flex-1 overflow-hidden">
        
        <aside class="w-64 flex flex-col bg-blue-900 p-4 overflow-hidden">
            <h3 class="text-lg font-semibold mb-4 text-gray-50">Navigation</h3>
            <nav class="space-y-2">
                <a href="<?php echo e(route('projects')); ?>" class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📋 Liste des projets
                </a>
                <a href="<?php echo e(route('projects.kanban', $project->project_id)); ?>"
                    class="block px-4 py-2 rounded bg-white text-gray-700 hover:bg-gray-200">
                    📊 Kanban
                </a>
                <a href="<?php echo e(route('projects.roadmap', $project->project_id)); ?>"
                    class="block px-4 py-2 rounded bg-blue-500 text-white">
                    🗓️ Roadmap
                </a>
            </nav>
        </aside>

        
        <div class="flex-1 p-6 overflow-auto">
            <!--[if BLOCK]><![endif]--><?php if($sprints->isEmpty()): ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">Aucun sprint créé pour ce projet.</p>
                    <p class="text-gray-400 text-sm mt-2">Créez des sprints depuis le Kanban pour visualiser la roadmap.</p>
                </div>
            <?php else: ?>
                
                <div class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">📊 Statistiques du Projet</h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-700">Répartition des tâches</h4>
                            <div class="space-y-4">
                                
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-gray-700">À faire</span>
                                        <span class="text-sm font-bold text-gray-900"><?php echo e($todoCount); ?> / <?php echo e($totalTasks); ?></span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-gray-500 h-3 rounded-full" style="width: <?php echo e($totalTasks > 0 ? ($todoCount / $totalTasks * 100) : 0); ?>%"></div>
                                    </div>
                                </div>

                                
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-yellow-700">En cours</span>
                                        <span class="text-sm font-bold text-yellow-900"><?php echo e($inProgressCount); ?> / <?php echo e($totalTasks); ?></span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-yellow-500 h-3 rounded-full" style="width: <?php echo e($totalTasks > 0 ? ($inProgressCount / $totalTasks * 100) : 0); ?>%"></div>
                                    </div>
                                </div>

                                
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-green-700">Terminé</span>
                                        <span class="text-sm font-bold text-green-900"><?php echo e($doneCount); ?> / <?php echo e($totalTasks); ?></span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-green-500 h-3 rounded-full" style="width: <?php echo e($totalTasks > 0 ? ($doneCount / $totalTasks * 100) : 0); ?>%"></div>
                                    </div>
                                </div>

                                
                                <!--[if BLOCK]><![endif]--><?php if($lateCount > 0): ?>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-red-700">⚠️ En retard</span>
                                        <span class="text-sm font-bold text-red-900"><?php echo e($lateCount); ?> / <?php echo e($totalTasks); ?></span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-red-500 h-3 rounded-full" style="width: <?php echo e($totalTasks > 0 ? ($lateCount / $totalTasks * 100) : 0); ?>%"></div>
                                    </div>
                                </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>

                        
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-700">Répartition visuelle</h4>
                            <div class="flex items-center justify-center">
                                <!--[if BLOCK]><![endif]--><?php if($totalTasks > 0): ?>
                                    <?php
                                        $todoPercent = round(($todoCount / $totalTasks) * 100);
                                        $inProgressPercent = round(($inProgressCount / $totalTasks) * 100);
                                        $donePercent = round(($doneCount / $totalTasks) * 100);
                                    ?>
                                    <div class="relative w-64 h-64">
                                        <svg viewBox="0 0 100 100" class="transform -rotate-90">
                                            
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#22c55e" stroke-width="20"
                                                    stroke-dasharray="<?php echo e($donePercent * 2.51); ?> 251" />
                                            
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#eab308" stroke-width="20"
                                                    stroke-dasharray="<?php echo e($inProgressPercent * 2.51); ?> 251"
                                                    stroke-dashoffset="<?php echo e(-$donePercent * 2.51); ?>" />
                                            
                                            <circle cx="50" cy="50" r="40" fill="none" stroke="#6b7280" stroke-width="20"
                                                    stroke-dasharray="<?php echo e($todoPercent * 2.51); ?> 251"
                                                    stroke-dashoffset="<?php echo e(-($donePercent + $inProgressPercent) * 2.51); ?>" />
                                        </svg>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="text-center">
                                                <div class="text-3xl font-bold text-gray-800"><?php echo e($donePercent); ?>%</div>
                                                <div class="text-xs text-gray-500">Complété</div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="text-gray-400">Aucune tâche à afficher</p>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                                <div>
                                    <div class="w-4 h-4 bg-gray-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">À faire</div>
                                    <div class="text-gray-600"><?php echo e($todoCount); ?></div>
                                </div>
                                <div>
                                    <div class="w-4 h-4 bg-yellow-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">En cours</div>
                                    <div class="text-gray-600"><?php echo e($inProgressCount); ?></div>
                                </div>
                                <div>
                                    <div class="w-4 h-4 bg-green-500 rounded-full mx-auto mb-1"></div>
                                    <div class="font-semibold">Terminé</div>
                                    <div class="text-gray-600"><?php echo e($doneCount); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Timeline des Sprints</h3>
                    <div class="relative">
                        
                        <div class="absolute top-8 left-0 right-0 h-1 bg-gray-300"></div>

                        <div class="flex justify-between relative">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex flex-col items-center" style="flex: 1;">
                                    
                                    <div class="w-4 h-4 bg-blue-600 rounded-full border-4 border-white shadow-lg z-10"></div>

                                    
                                    <div class="mt-4 text-center bg-white border-2 border-blue-600 rounded-lg p-3 shadow-md min-w-[150px]">
                                        <div class="font-bold text-blue-900"><?php echo e($sprint->name); ?></div>
                                        <div class="text-xs text-gray-600 mt-1">
                                            <?php echo e($sprint->start_date->format('d/m/Y')); ?>

                                        </div>
                                        <div class="text-xs text-gray-600">
                                            <?php echo e($sprint->end_date->format('d/m/Y')); ?>

                                        </div>
                                        <div class="text-xs text-blue-600 font-semibold mt-1">
                                            <?php echo e($sprint->userstories->count()); ?> tâche(s)
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>

                
                <div class="mt-12">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Epics et Avancement</h3>

                    <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $epics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $epic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $matchEpic = !empty($search) && stripos($epic->name, $search) !== false;
                        ?>
                        <div class="mb-6 bg-white rounded-lg shadow-md border-l-4 border-<?php echo e($epic->color ?? 'blue'); ?>-500 p-4 <?php echo e($matchEpic ? 'ring-4 ring-green-400' : ''); ?>">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-3 rounded-full bg-<?php echo e($epic->color ?? 'blue'); ?>-500"></div>
                                    <h4 class="text-lg font-semibold text-gray-800"><?php echo e($epic->name); ?></h4>
                                    <span class="text-sm text-gray-500">(<?php echo e($epic->userstories->count()); ?> user stories)</span>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-<?php echo e($epic->progress == 100 ? 'green' : 'blue'); ?>-600">
                                        <?php echo e($epic->progress); ?>%
                                    </div>
                                    <div class="text-xs text-gray-500">Complété</div>
                                </div>
                            </div>

                            
                            <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                                <div class="bg-<?php echo e($epic->progress == 100 ? 'green' : 'blue'); ?>-600 h-3 rounded-full transition-all duration-300"
                                     style="width: <?php echo e($epic->progress); ?>%">
                                </div>
                            </div>

                            <!--[if BLOCK]><![endif]--><?php if($epic->description): ?>
                                <p class="text-sm text-gray-600 mb-3"><?php echo e($epic->description); ?></p>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            
                            <?php if(!empty($search)): ?>
                                <?php
                                    $matchingStories = $epic->userstories->filter(function($story) use ($search) {
                                        return stripos($story->name, $search) !== false;
                                    });
                                ?>
                                <!--[if BLOCK]><![endif]--><?php if($matchingStories->count() > 0): ?>
                                    <div class="mb-3">
                                        <h5 class="text-sm font-semibold text-green-700 mb-1">Correspondances</h5>
                                        <div class="flex flex-wrap gap-2">
                                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $matchingStories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-50 text-green-800 ring-2 ring-green-400">
                                                    <?php echo e($ms->name); ?>

                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                        </div>
                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            
                            <div class="grid grid-cols-<?php echo e(min($sprints->count(), 6)); ?> gap-2">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $sprints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sprint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $storiesInSprint = $epic->userstories->filter(function($story) use ($sprint) {
                                            return $story->sprints->contains('sprint_id', $sprint->sprint_id);
                                        });
                                        $count = $storiesInSprint->count();

                                        // Compter les tâches par état
                                        $statesCounts = [];
                                        foreach($states as $state) {
                                            $statesCounts[$state->name] = $storiesInSprint->filter(function($story) use ($sprint, $state) {
                                                $pivot = $story->sprints->where('sprint_id', $sprint->sprint_id)->first()?->pivot;
                                                return $pivot && $pivot->state_id == $state->state_id;
                                            })->count();
                                        }
                                    ?>

                                    <div class="bg-gray-50 rounded p-2 text-center border border-gray-200">
                                        <div class="text-xs font-semibold text-gray-700 mb-1"><?php echo e($sprint->name); ?></div>
                                        <div class="text-lg font-bold text-blue-600"><?php echo e($count); ?></div>
                                        <!--[if BLOCK]><![endif]--><?php if($count > 0): ?>
                                            <div class="text-xs text-gray-500 mt-1">
                                                <?php $__currentLoopData = $statesCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stateName => $stateCount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <!--[if BLOCK]><![endif]--><?php if($stateCount > 0): ?>
                                                        <div><?php echo e($stateName); ?>: <?php echo e($stateCount); ?></div>
                                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                            </div>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                            <p class="text-gray-500">Aucune epic créée pour ce projet.</p>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                
                <div class="mt-12 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 shadow-md">
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">Vue d'ensemble du projet</h3>
                    <div class="grid grid-cols-4 gap-4">
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-blue-600"><?php echo e($sprints->count()); ?></div>
                            <div class="text-sm text-gray-600 mt-1">Sprints</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-purple-600"><?php echo e($epics->count()); ?></div>
                            <div class="text-sm text-gray-600 mt-1">Epics</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <div class="text-3xl font-bold text-green-600"><?php echo e($epics->sum(fn($e) => $e->userstories->count())); ?></div>
                            <div class="text-sm text-gray-600 mt-1">User Stories</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow text-center">
                            <?php
                                $totalStories = $epics->sum(fn($e) => $e->userstories->count());
                                $avgProgress = $totalStories > 0 ? round($epics->sum('progress') / $epics->count()) : 0;
                            ?>
                            <div class="text-3xl font-bold text-orange-600"><?php echo e($avgProgress); ?>%</div>
                            <div class="text-sm text-gray-600 mt-1">Progression moyenne</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\MMI3\SAE501\resources\views/livewire/project/roadmap.blade.php ENDPATH**/ ?>