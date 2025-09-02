<?php
require_once '../config/database.php';
require_once 'JWT.php';

session_start();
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

$email = trim($data['email']);
$password = $data['password'];

// Validation
if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos os campos são obrigatórios']);
    exit;
}

// Check user credentials
$stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(['error' => 'E-mail ou senha incorretos']);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'E-mail ou senha incorretos']);
    exit;
}

// Remove password from user data
unset($user['password']);

// Generate JWT token
$token = JWT::generate_token($user);

// Store token in session
$_SESSION['token'] = $token;
$_SESSION['user'] = $user;

echo json_encode([
    'success' => true,
    'message' => 'Login realizado com sucesso',
    'token' => $token,
    'user' => $user,
    'redirect' => '../index.php'
]);

$stmt->close();
$conn->close();
?>
