<?php
require __DIR__ . '/config/database.php';

$stmt = $pdo->query("SELECT id, nombre, descripcion, precio FROM productos");
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda - Productos</title>
</head>
<body>
    <h1>Lista de productos</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
        </tr>

        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['descripcion'] ?? '') ?></td>
            <td><?= number_format($p['precio'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>