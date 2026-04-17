<?php
include "db.php";

class Crud extends Conexion{
    public function actualizar($id,$nombre,$visitada,$fecha,$entrada,$salida){
        $db = parent::conectar();

        // Verificar la hora de salida
        $verificar = "SELECT hora_salida FROM visitas WHERE id='$id'";
        $resultado = mysqli_query($db, $verificar);
        $dato = mysqli_fetch_assoc($resultado);

        if($dato['hora_salida'] == NULL){
            if($salida != NULL && $salida != ""){
                $sql = "UPDATE visitas SET
                nombre_completo='$nombre',
                persona_visitada='$visitada',
                fecha='$fecha',
                hora_entrada='$entrada',
                hora_salida='$salida'
                WHERE id='$id'";
            }else{
                $sql = "UPDATE visitas SET
                nombre_completo='$nombre',
                persona_visitada='$visitada',
                fecha='$fecha',
                hora_entrada='$entrada'
                WHERE id='$id'";
            }
        }else{
            //niega cambiar hora_salida
            $sql = "UPDATE visitas SET
            nombre_completo='$nombre',
            persona_visitada='$visitada',
            fecha='$fecha',
            hora_entrada='$entrada'
            WHERE id='$id'";
        }

        $respuesta = mysqli_query($db, $sql);

        if($respuesta){
            header("Location: index.php");
        }else{
            echo "No Actualizado";
        }
    }
}

$id = $_POST["id"];
$nombre = $_POST["nombre_completo"];
$visitada = $_POST["persona_visitada"];
$fecha = $_POST["fecha"];
$entrada = $_POST["hora_entrada"];
$salida = isset($_POST["hora_salida"]) ? $_POST["hora_salida"] : NULL;

$crud = new Crud();
$crud->actualizar($id,$nombre,$visitada,$fecha,$entrada,$salida);
?>