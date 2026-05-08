<h1>Creacion de Usuarios</h1>

<form action="/usuarios/crear" method="POST">
    <?php echo csrf_field(); ?>
    <p> Nombre: <input type="text" name="name"> </p>
    <?php $__currentLoopData = $errors->get('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <p> Email: <input type="text" name="email"> </p>
    <?php $__currentLoopData = $errors->get('email'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <p> Password: <input type="password" name="password"> </p>
    <?php $__currentLoopData = $errors->get('password'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <br>
    <input type="submit" value="Crear Usuario">
</form>
<!-- Muestra errores de validacion
<?php if($errors->any()): ?>
    <ul>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
   <?php endif; ?>   
  -->  


<?php /**PATH /var/www/html/resources/views/usuarios_crear.blade.php ENDPATH**/ ?>