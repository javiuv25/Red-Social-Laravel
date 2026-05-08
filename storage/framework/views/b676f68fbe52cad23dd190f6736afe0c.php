<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Valoración
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg ring-1 ring-gray-200">
                <div class="border-b border-gray-100 bg-gradient-to-r from-amber-50 to-white px-6 py-4">
                    <p class="text-sm text-gray-600">Libro</p>
                    <p class="text-lg font-semibold text-gray-900"><?php echo e($libro->titulo); ?></p>
                </div>
                <div class="p-6 sm:p-8 space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Puntuación</p>
                        <p class="mt-1 text-2xl text-amber-500" aria-hidden="true">
                            <?php echo e(str_repeat('★', $valoracion->puntuacion)); ?><?php echo e(str_repeat('☆', 5 - $valoracion->puntuacion)); ?>

                            <span class="text-base font-normal text-gray-600">(<?php echo e($valoracion->puntuacion); ?>/5)</span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Usuario</p>
                        <p class="mt-1 text-gray-900"><?php echo e($valoracion->user->name); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fecha</p>
                        <p class="mt-1 text-gray-700"><?php echo e($valoracion->created_at->format('d/m/Y H:i')); ?></p>
                    </div>
                    <div class="border-t border-gray-100 pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Comentario</p>
                        <?php if($valoracion->comentario): ?>
                            <p class="mt-2 text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($valoracion->comentario); ?></p>
                        <?php else: ?>
                            <p class="mt-2 text-sm italic text-gray-400">Sin comentario de texto.</p>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-col gap-2 pt-4 sm:flex-row sm:gap-4">
                        <a href="<?php echo e(url('/libros/'.$libro->id.'/valoraciones')); ?>" class="text-sm text-indigo-600 hover:text-indigo-900">
                            ← Listado de valoraciones
                        </a>
                        <a href="<?php echo e(url('/libros/'.$libro->id)); ?>" class="text-sm text-indigo-600 hover:text-indigo-900">
                            Ver ficha del libro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/libro_valoracion.blade.php ENDPATH**/ ?>