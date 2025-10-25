<?php
// app/models/Package.php
class Package {
    public static function all(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT * FROM packages ORDER BY id DESC")->fetchAll();
    }

    public static function options(): array {
        $pdo = Database::connect();
        return $pdo->query("SELECT id, code FROM packages ORDER BY code")->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM packages WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $pdo = Database::connect();
        $st = $pdo->prepare("INSERT INTO packages (code,description,weight_kg,dimensions) VALUES (?,?,?,?)");
        $st->execute([
            trim($data['code'] ?? ''),
            trim($data['description'] ?? ''),
            ($data['weight_kg'] ?? '') !== '' ? (float)$data['weight_kg'] : null,
            trim($data['dimensions'] ?? ''),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE packages SET code=?, description=?, weight_kg=?, dimensions=? WHERE id=?");
        return $st->execute([
            trim($data['code'] ?? ''),
            trim($data['description'] ?? ''),
            ($data['weight_kg'] ?? '') !== '' ? (float)$data['weight_kg'] : null,
            trim($data['dimensions'] ?? ''),
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("DELETE FROM packages WHERE id=?");
        return $st->execute([$id]);
    }
}
