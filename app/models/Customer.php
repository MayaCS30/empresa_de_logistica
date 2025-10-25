<?php
// app/models/Customer.php
class Customer {
    public static function all(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
    }

    public static function options(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT id, name FROM customers ORDER BY name")->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM customers WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $pdo = Database::connect();
        $st = $pdo->prepare("INSERT INTO customers (name,email,phone) VALUES (?,?,?)");
        $st->execute([
            trim($data['name'] ?? ''),
            trim($data['email'] ?? ''),
            trim($data['phone'] ?? ''),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE customers SET name=?, email=?, phone=? WHERE id=?");
        return $st->execute([
            trim($data['name'] ?? ''),
            trim($data['email'] ?? ''),
            trim($data['phone'] ?? ''),
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("DELETE FROM customers WHERE id=?");
        return $st->execute([$id]);
    }
}
