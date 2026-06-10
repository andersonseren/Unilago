<?php
session_start();
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nombre = trim(filter_input(INPUT_POST, 'nombre_equipo', FILTER_SANITIZE_STRING));
        $marca = trim(filter_input(INPUT_POST, 'marca', FILTER_SANITIZE_STRING));
        $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $puntuacion = filter_input(INPUT_POST, 'puntuacion', FILTER_VALIDATE_INT);
        $comentario = trim(filter_input(INPUT_POST, 'comentario', FILTER_SANITIZE_STRING));
        
        if (empty($nombre) || empty($marca)) throw new Exception("Nombre y marca son obligatorios");
        if ($precio === false || $precio <= 0) throw new Exception("Precio inválido");
        if (!$puntuacion || $puntuacion < 1 || $puntuacion > 5) throw new Exception("Puntuación entre 1 y 5");
        
        $sql = "INSERT INTO resenas (nombre_equipo, marca, precio, puntuacion, comentario) 
                VALUES (:nom, :mar, :pre, :pun, :com)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nombre,
            ':mar' => $marca,
            ':pre' => $precio,
            ':pun' => $puntuacion,
            ':com' => $comentario ?: null
        ]);
        
        $_SESSION['mensaje'] = "Reseña guardada";
        $_SESSION['tipo'] = "success";
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Error: " . $e->getMessage();
        $_SESSION['tipo'] = "error";
    }
    header("Location: index.php");
    exit();
}
?>