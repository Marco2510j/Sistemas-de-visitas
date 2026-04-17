<?php

class Conexion{
    public function conectar(){
        return mysqli_connect(
            "localhost",
            "root",
            "Jimenez10",
            "crud_visitas"
        );
    }
}

