<?php
require_once 'db.php';
require_once 'headers.php';

// Récupération du token depuis l’en-tête Authorization
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? null;

if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    echo json_encode(["error" => "Token missing"]);
    exit;
}

$token = $matches[1];

// Vérifier si le token existe
$stmt = $pdo->prepare("SELECT id FROM users WHERE api_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["error" => "Invalid token"]);
    exit;
}

// Invalider le token
$pdo->prepare("UPDATE users SET api_token = NULL WHERE id = ?")
    ->execute([$user['id']]);

echo json_encode([
    "message" => "Logout successful"
]);
