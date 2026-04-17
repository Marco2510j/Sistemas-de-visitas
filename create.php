<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear una vista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Registrar visita</h2>
    <form method="POST" action="store.php">
    <input type="text" name="nombre_completo" class="form-control mb-2" placeholder="Nombre completo">
    <input type="text" name="persona_visitada" class="form-control mb-2" placeholder="Persona Visitada">
    <input type="date" name="fecha" class="form-control mb-2">
    <input type="time" name="hora_entrada" class="form-control mb-3">
    <button type="submit" class="btn btn-success">Guardar</button>
    </form>

</div>

</body>
</html>