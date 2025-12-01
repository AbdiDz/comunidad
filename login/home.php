<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
// Aquí puedes agregar contenido de bienvenida o redirigir al foro
header("Location: foro/foro.php");
exit;
?>