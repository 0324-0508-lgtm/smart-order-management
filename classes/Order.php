<?php
require_once __DIR__ . '/../config/Database.php';

class Order {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create(int $customerId, int $userId, string $productName, int $quantity): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO orders (customer_id, user_id, product_name, quantity, order_date) VALUES (?, ?, ?, ?, NOW())"
        );
        return $stmt->execute([$customerId, $userId, $productName, $quantity]);
    }

    public function getAllWithDetails(): array {
        return $this->pdo->query("
            SELECT
                orders.id,
                orders.product_name,
                orders.quantity,
                orders.order_date,
                customers.name AS customer_name,
                customers.contact AS customer_contact,
                users.name AS created_by
            FROM orders
            JOIN customers ON orders.customer_id = customers.id
            JOIN users ON orders.user_id = users.id
            ORDER BY orders.order_date DESC
        ")->fetchAll();
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM orders WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function recentOrders(int $limit = 5): array {
        $stmt = $this->pdo->prepare("
            SELECT orders.id, orders.product_name, orders.quantity, orders.order_date,
                   customers.name AS customer_name, users.name AS created_by
            FROM orders
            JOIN customers ON orders.customer_id = customers.id
            JOIN users ON orders.user_id = users.id
            ORDER BY orders.order_date DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}