<?php
require_once '../config/database.php';
require_once 'JWT.php';
require_once 'auth_middleware.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user = check_auth();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$current_password = $data['current_password'];
$new_password = $data['new_password'];
$confirm_password = $data['confirm_password'];

// Validation
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos os campos são obrigatórios']);
    exit;
}

if ($new_password !== $confirm_password) {
    http_response_code(400);
    echo json_encode(['error' => 'As senhas não coincidem']);
    exit;
}

// Verify current password
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if (!password_verify($current_password, $user_data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Senha atual incorreta']);
    exit;
}

// Update password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashed_password, $user['id']);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Senha alterada com sucesso'
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao alterar senha']);
}

$stmt->close();
$conn->close();
?>
