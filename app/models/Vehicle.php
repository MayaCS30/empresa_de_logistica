<?php
// app/models/Vehicles.php
class Vehicle {
    public static function all(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT * FROM vehicles ORDER BY id DESC")->fetchAll();
    }

    public static function options(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT id, plate FROM vehicles ORDER BY plate")->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM vehicles WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $pdo = Database::connect();
        $st = $pdo->prepare("INSERT INTO vehicles (plate,brand,model,year) VALUES (?,?,?,?)");
        $st->execute([
            trim($data['plate'] ?? ''),
            trim($data['brand'] ?? ''),
            trim($data['model'] ?? ''),
            ($data['year'] ?? '') !== '' ? (int)$data['year'] : null,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE vehicles SET plate=?, brand=?, model=?, year=? WHERE id=?");
        return $st->execute([
            trim($data['plate'] ?? ''),
            trim($data['brand'] ?? ''),
            trim($data['model'] ?? ''),
            ($data['year'] ?? '') !== '' ? (int)$data['year'] : null,
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("DELETE FROM vehicles WHERE id=?");
        return $st->execute([$id]);
    }
}
