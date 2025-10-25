<?php
// app/models/Shipments.php
class Shipment {
    public static function allWithJoins(): array {
        $pdo = Database::connect();
        $sql = "SELECT s.*,
                       c.name  AS customer_name,
                       d.name  AS driver_name,
                       v.plate AS vehicle_plate,
                       p.code  AS package_code
                FROM shipments s
                JOIN customers c ON c.id = s.customer_id
                JOIN drivers   d ON d.id = s.driver_id
                JOIN vehicles  v ON v.id = s.vehicle_id
                JOIN packages  p ON p.id = s.package_id
                ORDER BY s.id DESC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM shipments WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $pdo = Database::connect();
        $st = $pdo->prepare("INSERT INTO shipments
            (customer_id, driver_id, vehicle_id, package_id, ship_date, delivery_date, status, notes)
            VALUES (?,?,?,?,?,?,?,?)");
        $st->execute([
            (int)($data['customer_id'] ?? 0),
            (int)($data['driver_id'] ?? 0),
            (int)($data['vehicle_id'] ?? 0),
            (int)($data['package_id'] ?? 0),
            ($data['ship_date'] ?? '') ?: null,
            ($data['delivery_date'] ?? '') ?: null,
            $data['status'] ?? 'pending',
            trim($data['notes'] ?? ''),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE shipments
            SET customer_id=?, driver_id=?, vehicle_id=?, package_id=?, ship_date=?, delivery_date=?, status=?, notes=?
            WHERE id=?");
        return $st->execute([
            (int)($data['customer_id'] ?? 0),
            (int)($data['driver_id'] ?? 0),
            (int)($data['vehicle_id'] ?? 0),
            (int)($data['package_id'] ?? 0),
            ($data['ship_date'] ?? '') ?: null,
            ($data['delivery_date'] ?? '') ?: null,
            $data['status'] ?? 'pending',
            trim($data['notes'] ?? ''),
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $st = $pdo->prepare("DELETE FROM shipments WHERE id=?");
        return $st->execute([$id]);
    }
}
