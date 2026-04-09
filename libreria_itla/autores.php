<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Librería ITLA - Autores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Librería</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Libros</a>
                <a class="nav-link active" href="autores.php">Autores</a>
                <a class="nav-link" href="contacto.php">Contacto</a>
            </div>
        </div>
    </nav>

    <h1>Nuestros Autores</h1>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>País</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM autores");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['nombre']}</td>
                        <td>{$row['nacionalidad']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>