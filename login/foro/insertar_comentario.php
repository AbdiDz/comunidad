<?php
session_start(); // Asegúrate que haya sesión
$conexion = new mysqli("localhost", "root", "", "cybercentinel");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Suponiendo que el ID del usuario logueado está guardado en sesión
if (!isset($_SESSION['user_id'])) {
    echo "Usuario no autenticado.";
    exit;
}

$user = $_SESSION['user_id'];
$subject = $_POST['subject'] ?? '';
$comment = $_POST['comment'] ?? '';
$imagenPath = null;

// Subir imagen si existe
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $directorio = "uploads/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }
    $nombreArchivo = basename($_FILES["imagen"]["name"]);
    $rutaFinal = $directorio . uniqid() . "_" . $nombreArchivo;
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaFinal);
    $imagenPath = $rutaFinal;
}

$sql = "INSERT INTO foro (user, subject, comment, imagen) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("isss", $user, $subject, $comment, $imagenPath);

if ($stmt->execute()) {
    echo "Comentario insertado correctamente.";
} else {
    echo "Error al insertar comentario: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
