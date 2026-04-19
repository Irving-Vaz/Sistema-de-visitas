<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Visita</title>
    <link rel="stylesheet" href="CSS/boostrap.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Registrar Visita</h3>

    <form action="store.php" method="POST">
        <label for="">Datos del visitante</label>
        <input type="text" name="nombreVisitante" class="form-control mb-2" placeholder="Nombre" required>
        <input type="text" name="apePaternoVisitante" class="form-control mb-2" placeholder="Apellido Paterno" required>
        <input type="text" name="apeMaternoVisitante" class="form-control mb-2" placeholder="Apellido Materno">

        <label for="">Datos del personal a visitar</label>
        <input type="text" name="nombrePersonal" class="form-control mb-2" placeholder="Nombre Personal" required>
        <input type="text" name="apePaternoPersonal" class="form-control mb-2" placeholder="Apellido Paterno Personal" required>
        <input type="text" name="apeMaternoPersonal" class="form-control mb-3" placeholder="Apellido Materno Personal">

        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>