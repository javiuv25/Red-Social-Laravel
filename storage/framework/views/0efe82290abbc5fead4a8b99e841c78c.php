<h1>Valoraciones: <?php echo e($libro->titulo); ?></h1>

<p><a href="/libros/<?php echo e($libro->id); ?>/valoraciones/crear">Nueva valoración</a></p>
<p><a href="/libros/<?php echo e($libro->id); ?>">Volver al libro</a></p>

<ul>
    <?php $__currentLoopData = $valoraciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a href="/libros/<?php echo e($libro->id); ?>/valoraciones/<?php echo e($v->id); ?>">
                <?php echo e(str_repeat('★', $v->puntuacion)); ?><?php echo e(str_repeat('☆', 5 - $v->puntuacion)); ?>

            </a>
            — <?php echo e($v->user->name); ?>

            <?php if($v->comentario): ?>
                — <?php echo e(\Illuminate\Support\Str::limit($v->comentario, 80)); ?>

            <?php endif; ?>
            <small>(<?php echo e($v->created_at->format('d/m/Y H:i')); ?>)</small>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>

<?php if($valoraciones->isEmpty()): ?>
    <p>Aún no hay valoraciones. Sé el primero en <a href="/libros/<?php echo e($libro->id); ?>/valoraciones/crear">comentar</a>.</p>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/libro_valoraciones.blade.php ENDPATH**/ ?>