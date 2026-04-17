<?php
include "db.php";

class Crud extends Conexion{
    public function registrar($nombre,$visitada,$fecha,$entrada){
        $db = parent::conectar();
        $sql = "INSERT INTO visitas 
        (nombre_completo, persona_visitada, fecha, hora_entrada, hora_salida)
        VALUES
        ('$nombre','$visitada','$fecha','$entrada',NULL)";

        $respuesta = mysqli_query($db, $sql);

        if($respuesta){
            header("location:index.php");
        }else{
            echo "No registrado";
        }
    }
}

$nombre = $_POST["nombre_completo"];
$visitada = $_POST["persona_visitada"];
$fecha = $_POST["fecha"];
$entrada = $_POST["hora_entrada"];

$crud = new Crud();
$crud->registrar($nombre,$visitada,$fecha,$entrada);
?>