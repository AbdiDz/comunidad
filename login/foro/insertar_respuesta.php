<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "cybercentinel");

if ($conexion->connect_error) {
    die(json_encode(['error' => 'Conexión fallida: ' . $conexion->connect_error]));
}

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['error' => 'Usuario no autenticado']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comentario_id = intval($_POST['comentario_id'] ?? 0);
    $respuesta = trim($_POST['respuesta'] ?? '');
    $user_id = intval($_SESSION['user_id']);

    // Validación básica
    if ($comentario_id <= 0 || empty($respuesta)) {
        die(json_encode(['error' => 'Datos inválidos']));
    }

    // Verificar que el comentario existe
    $stmt = $conexion->prepare("SELECT id FROM foro WHERE id = ?");
    $stmt->bind_param("i", $comentario_id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows === 0) {
        die(json_encode(['error' => 'Comentario no encontrado']));
    }
    $stmt->close();

    // Insertar la respuesta
    $stmt = $conexion->prepare("INSERT INTO respuestas (comentario_id, user_id, respuesta) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $comentario_id, $user_id, $respuesta);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Respuesta guardada correctamente']);
    } else {
        echo json_encode(['error' => 'Error al guardar: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Método no permitido']);
}

$conexion->close();
?>