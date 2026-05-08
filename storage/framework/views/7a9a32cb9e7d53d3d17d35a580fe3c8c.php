<h1>Editar Usuario</h1>

<form action="/usuarios/<?php echo e($usuario->id); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <p> Nombre: <input type="text" name="name" value="<?php echo e($usuario->name); ?>"> </p>
        <?php $__currentLoopData = $errors->get('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p> Email: <input type="text" name="email" value="<?php echo e($usuario->email); ?>"> </p>
        <?php $__currentLoopData = $errors->get('email'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p> Password: <input type="password" name="password"> </p>
        <?php $__currentLoopData = $errors->get('password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <br>    
    <input type="submit" value="Actualizar Usuario">
</form><?php /**PATH /var/www/html/resources/views/usuarios_editar.blade.php ENDPATH**/ ?>