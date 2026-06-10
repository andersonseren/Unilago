<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="estilos.css"><title>Ver reseñas</title></head>
<body>
<div class="container">
    <h1>📋 Reseñas de equipos</h1>
    <a href="index.php">➕ Nueva reseña</a>
    <?php
    $stmt = $pdo->query("SELECT id, nombre_equipo, marca, precio, puntuacion, comentario, fecha_publicacion 
                          FROM resenas ORDER BY fecha_publicacion DESC");
    $resenas = $stmt->fetchAll();
    if ($resenas): ?>
        <table>
            <tr><th>Equipo</th><th>Marca</th><th>Precio</th><th>Punt.</th><th>Comentario</th><th>Fecha</th></tr>
            <?php foreach ($resenas as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['nombre_equipo']) ?></td>
                <td><?= htmlspecialchars($r['marca']) ?></td>
                <td>$<?= number_format($r['precio'], 2) ?></td>
                <td><?= str_repeat('⭐', $r['puntuacion']) ?></td>
                <td><?= nl2br(htmlspecialchars($r['comentario'] ?? '-')) ?></td>
                <td><?= date('d/m/Y', strtotime($r['fecha_publicacion'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No hay reseñas aún. <a href="index.php">¡Crea la primera!</a></p>
    <?php endif; ?>
</div>
</body>
</html>