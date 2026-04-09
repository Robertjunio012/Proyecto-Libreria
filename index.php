<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Librería ITLA - Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Librería</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="index.php">Libros</a>
                <a class="nav-link" href="autores.php">Autores</a>
                <a class="nav-link" href="contacto.php">Contacto</a>
            </div>
        </div>
    </nav>

    <h1>Listado de Libros</h1>
    <table class="table table-striped table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>Título</th>
                <th>Autor</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Aquí traemos los datos de la tabla que acabas de importar
            $stmt = $pdo->query("SELECT * FROM libros");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['titulo']}</td>
                        <td>{$row['autor']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>