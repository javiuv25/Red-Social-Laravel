<h1><?php echo e($libro->titulo); ?></h1>

<p><strong>Autor:</strong> <?php echo e($libro->autor); ?></p>
<p><strong>Editorial:</strong> <?php echo e($libro->editorial); ?></p>
<p><strong>Año:</strong> <?php echo e($libro->anio); ?></p>
<p><strong>ISBN:</strong> <?php echo e($libro->isbn); ?></p>
<?php if($libro->descripcion): ?>
    <p><strong>Descripción:</strong> <?php echo e($libro->descripcion); ?></p>
<?php endif; ?>

<p>
    <a href="/libros/<?php echo e($libro->id); ?>/valoraciones">Ver valoraciones</a>
    —
    <a href="/libros/<?php echo e($libro->id); ?>/valoraciones/crear">Comentar / valorar</a>
</p>
<p><a href="/libros">Volver al listado de libros</a></p>
<?php /**PATH /var/www/html/resources/views/libro.blade.php ENDPATH**/ ?>