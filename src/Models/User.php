<?php
namespace App\Models;
use App\Support\Database;
final class User {
    public function findByEmail(string $email): ?array { $s=Database::connection()->prepare('SELECT * FROM users WHERE email=:email'); $s->execute(['email'=>$email]); return $s->fetch() ?: null; }
    public function count(): int { return (int)Database::connection()->query('SELECT COUNT(*) FROM users')->fetchColumn(); }
    public function create(string $username,string $email,string $password,string $role='staff'): int {
        $s=Database::connection()->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(:u,:e,:p,:r)');
        $s->execute(['u'=>$username,'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT),'r'=>$role]); return (int)Database::connection()->lastInsertId();
    }
}
