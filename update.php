<?php
include 'conexion.php';
include 'crud.php';

if($_POST){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $personal = $_POST['personal'];
    $salida = $_POST['salida'] ?? NULL;

    $crud = new Crud();
    $crud->actualizar($id, $nombre, $personal, $salida);

    header("Location: index.php");
}
?>