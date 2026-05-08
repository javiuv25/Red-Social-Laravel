<h1>Editar libro</h1>

<form action="/libros/<?php echo e($libro->id); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <p>Título: <input type="text" name="titulo" value="<?php echo e(old('titulo', $libro->titulo)); ?>"></p>
    <?php $__currentLoopData = $errors->get('titulo'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Autor: <input type="text" name="autor" value="<?php echo e(old('autor', $libro->autor)); ?>"></p>
    <?php $__currentLoopData = $errors->get('autor'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Editorial: <input type="text" name="editorial" value="<?php echo e(old('editorial', $libro->editorial)); ?>"></p>
    <?php $__currentLoopData = $errors->get('editorial'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Año: <input type="number" name="anio" value="<?php echo e(old('anio', $libro->anio)); ?>"></p>
    <?php $__currentLoopData = $errors->get('anio'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>ISBN: <input type="text" name="isbn" value="<?php echo e(old('isbn', $libro->isbn)); ?>"></p>
    <?php $__currentLoopData = $errors->get('isbn'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="50"><?php echo e(old('descripcion', $libro->descripcion)); ?></textarea>
    </p>
    <?php $__currentLoopData = $errors->get('descripcion'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span style="color: red;"><?php echo e($error); ?></span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <p><input type="submit" value="Actualizar"></p>
</form>
<p><a href="/libros/<?php echo e($libro->id); ?>">Volver al libro</a></p>
<?php /**PATH /var/www/html/resources/views/libros_editar.blade.php ENDPATH**/ ?>