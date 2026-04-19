<?php
include 'conexion.php';
include 'crud.php';

if($_POST){
    $nombreV = $_POST['nombreVisitante'] . " " . $_POST['apePaternoVisitante'] . " " . $_POST['apeMaternoVisitante'];

    $personalV = $_POST['nombrePersonal'] . " " . $_POST['apePaternoPersonal'] . " " . $_POST['apeMaternoPersonal'];

    $crud = new Crud();
    $respuesta = $crud->Guardar($nombreV, $personalV);

    if($respuesta){
        header("Location: index.php");
        exit();
    } else {
        echo "Error al guardar";
    }
}
?>