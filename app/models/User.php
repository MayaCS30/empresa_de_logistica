<?php
// app/models/User.php
class User {
    public static function findByEmail(string $email): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email=?");
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function existsByEmail(string $email): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT 1 FROM users WHERE email=?");
        $st->execute([$email]);
        return (bool)$st->fetchColumn();
    }

    public static function create(string $name, string $email, string $plainPassword): int {
        $pdo = Database::connect();
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $st = $pdo->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)");
        $st->execute([$name, $email, $hash]);
        return (int)$pdo->lastInsertId();
    }

    public static function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}
