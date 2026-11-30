<?php
namespace App\Support;
final class Auth {
    public static function check(): bool { return isset($_SESSION['user']['user_id']); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function isAdmin(): bool { return (self::user()['role'] ?? '') === 'admin'; }
    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['user_id'=>(int)$user['user_id'], 'username'=>$user['username'], 'email'=>$user['email'], 'role'=>$user['role']];
        unset($_SESSION['_csrf']);
    }
    public static function logout(): void { $_SESSION = []; session_regenerate_id(true); }
    public static function requireAdmin(): void { if (!self::isAdmin()) { http_response_code(403); exit('Administrator access required.'); } }
}
