<?php
include 'conexion.php'; 
include 'crud.php';

$crud = new Crud();
$datos = $crud->mostrar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Visitas</title>
    <link rel="stylesheet" href="CSS/boostrap.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Control de Visitas</h2>

    <a href="create.php" class="btn btn-primary mb-3">+ Nueva Visita</a>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Visitante</th>
                <th>Persona Visitada</th>
                <th>Fecha</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Estatus</th>
                <th>Extra</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($datos)): ?>
                <?php foreach($datos as $dato): ?>
                <tr>
                    <td><?php echo $dato['id']; ?></td>
                    <td><?php echo $dato['nombre_completo']; ?></td>
                    <td><?php echo $dato['persona_visitada']; ?></td>
                    <td><?php echo $dato['fecha']; ?></td>
                    <td><?php echo $dato['hora_entrada']; ?></td>
                    <td><?php echo $dato['hora_salida'] ? $dato['hora_salida'] : ''; ?></td>
                    <td> <?php 
                                if ($dato['hora_salida'] == NULL) {
                                     echo "Dentro";
                                } else {
                                    echo "Fuera";
                                }
                        ?>
                    </td>
                    <td>
                        <?php if ($dato['hora_salida'] == NULL): ?>
                            <a href="salida.php?id=<?php echo $dato['id']; ?>" 
                            class="btn btn-success btn-sm">Adios</a>
                        <?php else: ?>
                            <span class="text-muted">Fuera</span>
                        <?php endif; ?>

                        <a href="delete.php?id=<?php echo $dato['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No hay registros</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>