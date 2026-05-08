<h1> Listado de Usuarios </h1>
<p><a href="/libros">Libros</a></p>
<ul>
    <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a href="/usuarios/<?php echo e($usuario->id); ?>">
                <?php echo e($usuario->name); ?> - </a> <?php echo e($usuario->email); ?> -

            <a href="/usuarios/<?php echo e($usuario->id); ?>/editar">Editar</a>
            <form action="/usuarios/<?php echo e($usuario->id); ?>" method="POST" style="display:inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <input type="submit" value="Eliminar">
            </form>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="submit" value="Cerrar sesión">
</form>
<?php /**PATH /var/www/html/resources/views/usuarios.blade.php ENDPATH**/ ?>