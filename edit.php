<?php
include "db.php";

$db = new Conexion();
$conn = $db->conectar();

$id = $_GET['id'];

$sql = "SELECT * FROM visitas WHERE id='$id'";
$resultado = mysqli_query($conn, $sql);
$dato = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Actualizar visita</h2>
    <form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?php echo $dato["id"]; ?>">
    <input type="text" name="nombre_completo" class="form-control mb-2" value="<?php echo $dato['nombre_completo']; ?>" placeholder="Nombre completo">
    <input type="text" name="persona_visitada" class="form-control mb-2" value="<?php echo $dato['persona_visitada'];?>" placeholder="Persona Visitada">
    <input type="date" name="fecha" class="form-control mb-2" value="<?php echo $dato['fecha'];?>">
    <label>Hora Entrada</label>
    <input type="time" name="hora_entrada" class="form-control mb-2" value="<?php echo $dato['hora_entrada'];?>">
    <label>Hora de Salida</label>
    <?php if($dato['hora_salida'] == NULL){ ?>
        <input type="time" name="hora_salida" class="form-control mb-3">
    <?php } else { ?>
        <input type="time" value="<?php echo $dato['hora_salida']; ?>" class="form-control mb-3" disabled>
    <?php } ?>
    <button type="submit" class="btn btn-warning">Actualizar</button>
    </form>

</div>

</body>
</html>