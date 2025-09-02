<?php
require_once 'JWT.php';

function check_auth() {
    if (!isset($_SESSION)) {
        session_start();
    }

    $token = null;
    
    // Primeiro, verifica a sessão
    if (isset($_SESSION['token'])) {
        $token = $_SESSION['token'];
    }
    
    // Depois verifica o header de autorização
    if (!$token) {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $auth_header = $headers['Authorization'];
            if (preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
                $token = $matches[1];
            }
        }
    }
    
    // Por fim, verifica a query string
    if (!$token && isset($_GET['token'])) {
        $token = $_GET['token'];
    }
    
    if (!$token) {
        return false;
    }
    
    $user_data = JWT::validate_token($token);
    if (!$user_data) {
        // Limpa a sessão se o token for inválido
        session_unset();
        session_destroy();
        return false;
    }
    
    return $user_data;
}
?>
