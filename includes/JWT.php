<?php
class JWT {
    private static $secret_key = 'your_secret_key_here'; // Change this to a secure key
    
    public static function generate_token($user_data) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'user_id' => $user_data['id'],
            'username' => $user_data['username'],
            'email' => $user_data['email'],
            'exp' => time() + (60 * 60 * 24) // 24 hours expiration
        ]);

        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret_key, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }
    
    public static function validate_token($token) {
        $parts = explode('.', $token);
        if (count($parts) != 3) {
            return false;
        }
        
        $header = base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[0]));
        $payload = base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1]));
        $signature = str_replace(['-', '_'], ['+', '/'], $parts[2]);
        
        $valid_signature = hash_hmac('sha256', $parts[0] . "." . $parts[1], self::$secret_key, true);
        $valid_signature_encoded = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($valid_signature));
        
        if ($signature !== $valid_signature_encoded) {
            return false;
        }
        
        $payload_data = json_decode($payload, true);
        if ($payload_data['exp'] < time()) {
            return false;
        }
        
        return $payload_data;
    }
}
?>
