<?php
// check_email.php
header('Content-Type: application/json');

// Configura conexión según tu BD
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cybercentinel";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['exists' => false]);
    exit;
}

$email = $_GET['email'] ?? '';
$email = $conn->real_escape_string($email);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['exists' => false]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM login WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

echo json_encode(['exists' => $stmt->num_rows > 0]);

$stmt->close();
$conn->close();
