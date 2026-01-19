<?php
require_once 'db.php';
require_once 'headers.php';

$data = json_decode(file_get_contents("php://input"), true);
$identifier = $data['identifier'] ?? null; // email ou username
$password = $data['password'] ?? null;

if (!$identifier || !$password) {
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode(["error" => "Identifiants incorrects"]);
    exit;
}

$token = bin2hex(random_bytes(32));
$pdo->prepare("UPDATE users SET api_token = ? WHERE id = ?")->execute([$token, $user['id']]);

echo json_encode([
    "message" => "Coonexion réussie ! Vous serez rediirigé vers votre tableau de bord",
    "token" => $token
]);
