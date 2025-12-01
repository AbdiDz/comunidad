<?php
header('Content-Type: application/json');
$conexion = new mysqli("localhost", "root", "", "cybercentinel");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Conexión fallida: " . $conexion->connect_error]));
}

// Consulta preparada para comentarios principales
$sql = "SELECT f.id, f.subject, f.comment, f.imagen, l.user as autor 
        FROM foro f
        JOIN login l ON f.user = l.id
        ORDER BY f.id DESC";

$resultado = $conexion->query($sql);
$comentarios = [];

while ($fila = $resultado->fetch_assoc()) {
    $comentario_id = intval($fila['id']);
    
    // Consulta preparada para respuestas
    $sqlResp = "SELECT r.id, r.respuesta, r.fecha, l.user as autor 
                FROM respuestas r
                JOIN login l ON r.user_id = l.id
                WHERE r.comentario_id = ?
                ORDER BY r.fecha ASC";
    
    $stmt = $conexion->prepare($sqlResp);
    $stmt->bind_param("i", $comentario_id);
    $stmt->execute();
    $respuestasResult = $stmt->get_result();
    $respuestas = [];
    
    while ($resp = $respuestasResult->fetch_assoc()) {
        $respuestas[] = [
            "id" => $resp['id'],
            "autor" => htmlspecialchars($resp['autor']),
            "texto" => htmlspecialchars($resp['respuesta']),
            "fecha" => $resp['fecha']
        ];
    }
    $stmt->close();

    $comentarios[] = [
        "id" => $comentario_id,
        "autor" => htmlspecialchars($fila['autor']),
        "asunto" => htmlspecialchars($fila['subject']),
        "texto" => htmlspecialchars($fila['comment']),
        "imagen" => $fila['imagen'],
        "respuestas" => $respuestas
    ];
}

echo json_encode($comentarios);
$conexion->close();
?>