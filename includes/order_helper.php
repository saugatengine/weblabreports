<?php
require_once __DIR__ . '/../config.php';

function get_menu_grouped(): array {
    $pdo = db();
    $categories = $pdo->query('SELECT id, name FROM menu_categories ORDER BY name')->fetchAll();
    $items = $pdo->query('SELECT id, category_id, name, description, price, is_available FROM menu_items ORDER BY name')->fetchAll();
    $byCat = [];
    foreach ($items as $item) {
        $byCat[$item['category_id']][] = $item;
    }
    $result = [];
    foreach ($categories as $cat) {
        $result[] = [
            'category' => $cat,
            'items' => $byCat[$cat['id']] ?? [],
        ];
    }
    return $result;
}

function fetch_order(int $orderId): ?array {
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ?');
    $stmt->execute([$orderId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fetch_order_items(int $orderId): array {
    $stmt = db()->prepare('SELECT oi.*, mi.name FROM order_items oi JOIN menu_items mi ON mi.id = oi.menu_item_id WHERE order_id = ?');
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

function calculate_order_total(int $orderId): float {
    $stmt = db()->prepare('SELECT IFNULL(SUM(total_price),0) AS total FROM order_items WHERE order_id = ?');
    $stmt->execute([$orderId]);
    $row = $stmt->fetch();
    return (float)($row['total'] ?? 0);
}

function create_order(?int $customerId, ?int $tableId, ?int $placedBy, array $items): int {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO orders (customer_id, table_id, placed_by, status, total_amount) VALUES (?, ?, ?, "pending", 0.00)')
            ->execute([$customerId, $tableId, $placedBy]);
        $orderId = (int)$pdo->lastInsertId();

        $getItem = $pdo->prepare('SELECT id, price FROM menu_items WHERE id = ? AND is_available = 1');
        $insertItem = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price, notes) VALUES (?, ?, ?, ?, ?, ?)');

        foreach ($items as $row) {
            $menuItemId = (int)$row['menu_item_id'];
            $qty = max(1, (int)$row['quantity']);
            $notes = $row['notes'] ?? null;
            $getItem->execute([$menuItemId]);
            $menu = $getItem->fetch();
            if (!$menu) {
                throw new Exception('Invalid or unavailable menu item: ' . $menuItemId);
            }
            $unitPrice = (float)$menu['price'];
            $totalPrice = $unitPrice * $qty;
            $insertItem->execute([$orderId, $menuItemId, $qty, $unitPrice, $totalPrice, $notes]);
        }

        $total = calculate_order_total($orderId);
        $pdo->prepare('UPDATE orders SET total_amount = ? WHERE id = ?')->execute([$total, $orderId]);
        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function update_order_status(int $orderId, string $status): void {
    $allowed = ['pending','in_kitchen','ready','served','cancelled','paid'];
    if (!in_array($status, $allowed, true)) {
        throw new InvalidArgumentException('Invalid status');
    }
    db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $orderId]);
}

function is_order_editable(array $order, ?array $user): bool {
    if (!$user) return false;
    if ($order['status'] !== 'pending') return false;
    if ($user['role'] === 'admin' || $user['role'] === 'employee') return true;
    return (int)$order['customer_id'] === (int)$user['id'];
}
