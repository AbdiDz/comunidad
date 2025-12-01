<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // pon tu contraseña si la tienes
$db = 'cybercentinel';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
