<?php
require 'conexion.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $user = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        $cpass = $_POST['confirm_password'] ?? '';

        if (empty($user) || empty($email) || empty($pass) || empty($cpass)) {
            echo "⚠️ Todos los campos son obligatorios.";
            exit;
        }

        if ($pass !== $cpass) {
            echo "⚠️ Las contraseñas no coinciden.";
            exit;
        }

        // Verificar si usuario o email ya existen
        $check = $conn->prepare("SELECT id FROM login WHERE email = ? OR user = ?");
        $check->bind_param("ss", $email, $user);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "⚠️ El usuario o correo ya están registrados.";
            exit;
        }

        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $insert = $conn->prepare("INSERT INTO login (user, email, pass, activo) VALUES (?, ?, ?, 1)");
        $insert->bind_param("sss", $user, $email, $hashed);

        if ($insert->execute()) {
            echo "✅ Registro exitoso. Ya puedes iniciar sesión.";
        } else {
            echo "❌ Error al registrar el usuario.";
        }
        $insert->close();
        $check->close();

    } elseif ($action === 'login') {
        $userOrEmail = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($userOrEmail) || empty($password)) {
            echo "⚠️ Usuario y contraseña requeridos.";
            exit;
        }

        $stmt = $conn->prepare("SELECT id, user, pass FROM login WHERE user = ? OR email = ?");
        $stmt->bind_param("ss", $userOrEmail, $userOrEmail);
        $stmt->execute();
        $stmt->bind_result($id, $username, $hashedPassword);

        if ($stmt->fetch()) {
            if (password_verify($password, $hashedPassword)) {
                // Guardar datos en sesión
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                echo "✅ Inicio de sesión exitoso.";
            } else {
                echo "❌ Contraseña incorrecta.";
            }
        } else {
            echo "❌ Usuario o correo no encontrados.";
        }
        $stmt->close();
    } else {
        echo "❌ Acción no reconocida.";
    }

    $conn->close();
} else {
    echo "❌ Método no permitido.";
}
?>
