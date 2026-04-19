<?php
    include 'conexion.php';
    include 'crud.php';

        if(isset($_GET['id'])){
            $id = $_GET['id'];

            $crud = new Crud();
            $crud->eliminar($id);

            header("Location: index.php");
        }
