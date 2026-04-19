<?php
include 'conexion.php';
include 'crud.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    date_default_timezone_set('America/Mexico_City');
    $horaSalida = date('H:i:s');

    $crud = new Crud();
    $crud->salida($id, $horaSalida);

    header("Location: index.php");
}
?>