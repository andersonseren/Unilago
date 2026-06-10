<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Reseñas - Registrar</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="container">
    <h1>📝 Reseña de equipo</h1>
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['tipo'] ?>"><?= htmlspecialchars($_SESSION['mensaje']) ?></div>
        <?php unset($_SESSION['mensaje']); unset($_SESSION['tipo']); ?>
    <?php endif; ?>
    <form action="guardar_resena.php" method="POST">
        <label>Nombre del equipo *</label>
        <input type="text" name="nombre_equipo" required maxlength="100">
        
        <label>Marca *</label>
        <input type="text" name="marca" required maxlength="50">
        
        <label>Precio (USD) *</label>
        <input type="number" name="precio" step="0.01" min="0.01" required>
        
        <label>Puntuación (1 a 5) *</label>
        <select name="puntuacion" required>
            <option value="">--</option>
            <?php for ($i=1;$i<=5;$i++) echo "<option>$i</option>"; ?>
        </select>
        
        <label>Comentario</label>
        <textarea name="comentario" rows="3"></textarea>
        
        <button type="submit">Guardar reseña</button>
    </form>
    <p><a href="resenas.php">Ver reseñas</a> | <a href="respaldo_mongo.php">Respaldar</a></p>
</div>
</body>
</html>