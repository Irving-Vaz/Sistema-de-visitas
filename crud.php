<?php 

class Crud extends Conexion {

    public function Guardar($nombreV, $personalV) {
        $conexion = parent::conectar();

        date_default_timezone_set('America/Mexico_City');
        $fecha = date('Y-m-d');
        $entrada = date('H:i:s');

        $sql = "INSERT INTO t_visitas (nombre_completo, persona_visitada, fecha, hora_entrada) 
                VALUES ('$nombreV', '$personalV', '$fecha', '$entrada')";

        $respuesta = mysqli_query($conexion, $sql);

        if(!$respuesta){
            die("Error al guardar: " . mysqli_error($conexion));
        }

        return $respuesta;
    }

    public function mostrar() {
        $conexion = parent::conectar();
        $sql = "SELECT * FROM t_visitas ORDER BY id DESC";
        $respuesta = mysqli_query($conexion, $sql);

        if(!$respuesta){
            die("Error al mostrar: " . mysqli_error($conexion));
        }

        return mysqli_fetch_all($respuesta, 
        MYSQLI_ASSOC
        );
    }

    public function eliminar($id) {
        $conexion = parent::conectar();
        $sql = "DELETE FROM t_visitas WHERE id = '$id'";
        return mysqli_query($conexion, $sql);
    }

    public function actualizar($id, $nombre, $personal, $salida) {
        $conexion = parent::conectar();
        $sql = "UPDATE t_visitas 
                SET nombre_completo = '$nombre', 
                    persona_visitada = '$personal', 
                    hora_salida = '$salida'
                WHERE id = '$id'";
        return mysqli_query($conexion, $sql);
    }

    public function actualizacion($id) {
        $conexion = parent::conectar();
        $sql = "SELECT * FROM t_visitas WHERE id = '$id'";
        $respuesta = mysqli_query($conexion, $sql);
        return mysqli_fetch_assoc($respuesta);
    }
    

    public function salida($id, $horaSalida){
        $conexion = parent::conectar();

        $sql = "UPDATE t_visitas 
                SET hora_salida = '$horaSalida'
                WHERE id = '$id'";

        return mysqli_query($conexion, $sql);
    }
}
?>