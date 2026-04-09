<?php 
include 'conexion.php'; 
$mensaje = "";

if ($_POST) {
    // Recibimos los datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $asunto = $_POST['asunto'];
    $comentario = $_POST['comentario'];

    $sql = "INSERT INTO contacto (nombre, correo, asunto, comentario) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $correo, $asunto, $comentario]);
    $mensaje = "¡Datos guardados con éxito!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Formulario de Contacto</h2>
    <?php if($mensaje) echo "<div class='alert alert-success'>$mensaje</div>"; ?>
    
    <form method="POST" class="mt-3">
        <input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2" required>
        <input type="email" name="correo" placeholder="Correo" class="form-control mb-2" required>
        <input type="text" name="asunto" placeholder="Asunto" class="form-control mb-2" required>
        <textarea name="comentario" placeholder="Comentario" class="form-control mb-2" required></textarea>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
    <br><a href="index.php">Volver al inicio</a>
</body>
</html>