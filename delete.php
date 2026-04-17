<?php
include "db.php";

$id = $_GET["id"];

class Crud extends Conexion{
    public function eliminar($id){

        $db = parent::conectar();
        $sql = "DELETE FROM visitas WHERE id='$id'";
        $respuesta = mysqli_query($db, $sql);
        if($respuesta){
            header("location:index.php");
        }else{
            echo "No eliminado";
        }
    }
}

$crud = new Crud();
$crud->eliminar($id);
?>