<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Visitas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h2 class="text-center mt-3">CRUD Visitas</h2>

<div class="container">

<a href="create.php" class="btn btn-primary mb-3">Nueva visita</a>

<table class="table table-bordered">
    <tr class="table-dark">
        <th>ID</th>
        <th>Nombre</th>
        <th>Visitado</th>
        <th>Fecha</th>
        <th>Entrada</th>
        <th>Salida</th>
        <th>Estado</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>

<?php
include "db.php";

$db = new Conexion();
$conexion = $db->conectar();

$sql = "SELECT * FROM visitas";
$resultado = mysqli_query($conexion, $sql);

while($dato = mysqli_fetch_array($resultado)):
?>

<tr>
    <td><?php echo $dato['id']; ?></td>
    <td><?php echo $dato['nombre_completo']; ?></td>
    <td><?php echo $dato['persona_visitada']; ?></td>
    <td><?php echo $dato['fecha']; ?></td>
    <td><?php echo $dato['hora_entrada']; ?></td>
    <td><?php echo $dato['hora_salida']; ?></td>

    <td>
        <?php 
            if ($dato['hora_salida'] == NULL) {
                echo "<span class='badge bg-success'>Dentro</span>";
            } else {
                echo "<span class='badge bg-danger'>Fuera</span>";
            }
        ?>
    </td>

    <td>
        <a href="edit.php?id=<?php echo $dato['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
    </td>

    <td>
        <a href="delete.php?id=<?php echo $dato['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('¿Eliminar esta visita?')">
           Eliminar
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>