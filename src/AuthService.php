<?php
namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Exception;

/**
 * Servicio de autenticación.
 * Implementa AuthInterface para el manejo seguro de contraseñas
 * y gestiona la generación y validación de tokens JWT.
 */
class AuthService implements AuthInterface {

    /**
     * Genera un hash seguro usando PASSWORD_BCRYPT.
     */
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Verifica una contraseña contra su hash almacenado.
     */
    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    /**
     * Genera un JWT firmado para el usuario autenticado.
     */
    public static function generateToken(int $userId, string $username): string {
        $issuedAt = time();
        $payload = [
            'iss'      => 'api_productos',
            'iat'      => $issuedAt,
            'exp'      => $issuedAt + JWT_EXPIRATION,
            'sub'      => $userId,
            'username' => $username
        ];

        return JWT::encode($payload, JWT_SECRET, 'HS256');
    }

    /**
     * Valida el JWT del header Authorization.
     * Termina con 401 si el token falta, es inválido o expiró.
     */
    public static function validateToken(): object {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (!str_starts_with($authHeader, 'Bearer ')) {
            http_response_code(401);
            echo json_encode(['error' => 'Token no proporcionado']);
            exit;
        }

        $token = substr($authHeader, 7);

        try {
            $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
            return $decoded;
        } catch (ExpiredException $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Token expirado']);
            exit;
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Token inválido']);
            exit;
        }
    }
}