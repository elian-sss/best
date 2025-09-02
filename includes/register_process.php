<?php
require_once '../config/database.php';
require_once 'JWT.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$username = trim($data['username']);
$email = trim($data['email']);
$password = $data['password'];
$confirm_password = $data['confirm_password'];

// Validation
if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos os campos são obrigatórios']);
    exit;
}

if ($password !== $confirm_password) {
    http_response_code(400);
    echo json_encode(['error' => 'As senhas não coincidem']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'E-mail inválido']);
    exit;
}

// Check if username or email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuário ou e-mail já existe']);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    $user_id = $stmt->insert_id;
    $user_data = [
        'id' => $user_id,
        'username' => $username,
        'email' => $email
    ];
    
    $token = JWT::generate_token($user_data);
    
    echo json_encode([
        'success' => true,
        'message' => 'Registro realizado com sucesso',
        'token' => $token,
        'user' => $user_data
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao registrar usuário']);
}

$stmt->close();
$conn->close();
?>
