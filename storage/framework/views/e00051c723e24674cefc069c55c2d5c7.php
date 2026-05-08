<h1>Crear libro</h1>

<form action="/libros/crear" method="POST">
    <?php echo csrf_field(); ?>
    <p>Título: <input type="text" name="titulo" value="<?php echo e(old('titulo')); ?>"></p>
    <?php $__currentLoopData = $errors->get('titulo'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Autor: <input type="text" name="autor" value="<?php echo e(old('autor')); ?>"></p>
    <?php $__currentLoopData = $errors->get('autor'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Editorial: <input type="text" name="editorial" value="<?php echo e(old('editorial')); ?>"></p>
    <?php $__currentLoopData = $errors->get('editorial'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Año: <input type="number" name="anio" value="<?php echo e(old('anio')); ?>"></p>
    <?php $__currentLoopData = $errors->get('anio'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>ISBN: <input type="text" name="isbn" value="<?php echo e(old('isbn')); ?>"></p>
    <?php $__currentLoopData = $errors->get('isbn'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="50"><?php echo e(old('descripcion')); ?></textarea>
    </p>
    <?php $__currentLoopData = $errors->get('descripcion'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p><input type="submit" value="Guardar"></p>
</form>
<p><a href="/libros">Volver al listado</a></p>
<?php /**PATH /var/www/html/resources/views/libros_crear.blade.php ENDPATH**/ ?>