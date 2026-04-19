<?php
        include 'conexion.php';
        include 'crud.php';

    $crud = new Crud();
    $id = $_GET['id'];
    $dato = $crud->actualizacion($id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar</title>
    <link rel="stylesheet" href="CSS/boostrap.css">
</head>
<body>

<div class="container mt-5">
    <h3>Editar Registro</h3>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $dato['id']; ?>">

        <input type="text" name="nombre" class="form-control mb-2"
            value="<?php echo $dato['nombre_completo']; ?>">

        <input type="text" name="personal" class="form-control mb-2"
            value="<?php echo $dato['persona_visitada']; ?>">

        <label>Hora de salida</label>
        <?php if($dato['hora_salida'] == NULL): ?>
            <input type="time" name="salida" class="form-control mb-3">
        <?php else: ?>
            <input type="text" class="form-control mb-3" 
                value="<?php echo $dato['hora_salida']; ?>" disabled>
        <?php endif; ?>

        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>