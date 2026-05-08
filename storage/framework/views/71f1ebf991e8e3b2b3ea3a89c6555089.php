<h1>Listado de libros</h1>
<p><a href="/libros/crear">Crear libro</a></p>
<ul>
    <?php $__currentLoopData = $libros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $libro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a href="/libros/<?php echo e($libro->id); ?>"><?php echo e($libro->titulo); ?></a>
            — <?php echo e($libro->autor); ?>

            <a href="/libros/<?php echo e($libro->id); ?>/editar">Editar</a>
            <form action="/libros/<?php echo e($libro->id); ?>" method="POST" style="display:inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <input type="submit" value="Eliminar">
            </form>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<p><a href="/usuarios">Usuarios</a></p>
<form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="submit" value="Cerrar sesión">
</form>
<?php /**PATH /var/www/html/resources/views/libros.blade.php ENDPATH**/ ?>