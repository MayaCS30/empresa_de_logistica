<?php
// app/models/Drivers.php
class Driver {
    public static function all(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT * FROM drivers ORDER BY id DESC")->fetchAll();
    }

    public static function options(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT id, name FROM drivers ORDER BY name")->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM drivers WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $pdo = Database::connect();
        $st = $pdo->prepare("INSERT INTO drivers (name,license_number,phone) VALUES (?,?,?)");
        $st->execute([
            trim($data['name'] ?? ''),
            trim($data['license_number'] ?? $data['license'] ?? ''),
            trim($data['phone'] ?? ''),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE drivers SET name=?, license_number=?, phone=? WHERE id=?");
        return $st->execute([
            trim($data['name'] ?? ''),
            trim($data['license_number'] ?? $data['license'] ?? ''),
            trim($data['phone'] ?? ''),
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("DELETE FROM drivers WHERE id=?");
        return $st->execute([$id]);
    }
}
