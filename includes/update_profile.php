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

$username = trim($data['username']);
$email = trim($data['email']);

// Validation
if (empty($username) || empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos os campos são obrigatórios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'E-mail inválido']);
    exit;
}

// Check if username or email already exists (excluding current user)
$stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
$stmt->bind_param("ssi", $username, $email, $user['id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuário ou e-mail já existe']);
    exit;
}

// Update user information
$stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
$stmt->bind_param("ssi", $username, $email, $user['id']);

if ($stmt->execute()) {
    $user_data = [
        'id' => $user['id'],
        'username' => $username,
        'email' => $email
    ];
    
    $token = JWT::generate_token($user_data);
    
    echo json_encode([
        'success' => true,
        'message' => 'Perfil atualizado com sucesso',
        'token' => $token,
        'user' => $user_data
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao atualizar perfil']);
}

$stmt->close();
$conn->close();
?>
