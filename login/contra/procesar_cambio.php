<?php
// Conexión a la base de datos (modifica con tus datos reales)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cybercentinel";

$conn = new mysqli($servername, $username, $password, $dbname);

// Revisar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Solo si es POST y vienen los datos
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $newPassword = $_POST['newPassword'];

    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Email inválido.";
        exit;
    }

    // Buscar usuario por email
    $stmt = $conn->prepare("SELECT id, pass FROM login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si no existe
    if ($result->num_rows === 0) {
        echo "❌ El correo no está registrado.";
        exit;
    }

    $row = $result->fetch_assoc();
    $userId = $row['id'];
    $oldHashedPassword = $row['pass'];

    // Verificar que la nueva contraseña sea diferente
    if (password_verify($newPassword, $oldHashedPassword)) {
        echo "❌ La nueva contraseña debe ser diferente a la actual.";
        exit;
    }

    // Hashear nueva contraseña
    $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Actualizar contraseña
    $updateStmt = $conn->prepare("UPDATE login SET pass = ? WHERE id = ?");
    $updateStmt->bind_param("si", $newHashedPassword, $userId);
    if ($updateStmt->execute()) {
        echo "✅ Contraseña actualizada exitosamente.";
    } else {
        echo "❌ Error al actualizar la contraseña.";
    }

    $updateStmt->close();
    $stmt->close();
    $conn->close();
} else {
    echo "❌ Método no permitido.";
}
?>
