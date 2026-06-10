<?php
session_start();
require_once 'config.php';
try {
    $resenas = $pdo->query("SELECT * FROM resenas ORDER BY fecha_publicacion DESC")->fetchAll();
    if (!$resenas) {
        throw new Exception("No hay datos para respaldar");
    }

    $backupPath = getBackupPath();
    $backupData = [
        'fecha_respaldo' => date('c'),
        'count' => count($resenas),
        'resenas' => array_map(function ($r) {
            return [
                'id' => (int)$r['id'],
                'nombre_equipo' => $r['nombre_equipo'],
                'marca' => $r['marca'],
                'precio' => (float)$r['precio'],
                'puntuacion' => (int)$r['puntuacion'],
                'comentario' => $r['comentario'],
                'fecha_publicacion' => $r['fecha_publicacion'],
            ];
        }, $resenas),
    ];

    if (false === file_put_contents($backupPath, json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        throw new Exception('No se pudo escribir el archivo de respaldo.');
    }

    $_SESSION['mensaje'] = "Respaldo exitoso: " . count($resenas) . " reseñas guardadas en data/resenas_backup.json";
    $_SESSION['tipo'] = "success";
} catch (Exception $e) {
    $_SESSION['mensaje'] = "Error: " . $e->getMessage();
    $_SESSION['tipo'] = "error";
}
header("Location: index.php");
exit();
?>