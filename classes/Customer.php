<?php
require_once __DIR__ . '/../config/Database.php';

class Customer {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create(string $name, string $contact, string $address): bool {
        $stmt = $this->pdo->prepare("INSERT INTO customers (name, contact, address) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $contact, $address]);
    }

    public function read(): array {
        return $this->pdo->query("SELECT * FROM customers ORDER BY created_at DESC")->fetchAll();
    }

    public function find(int $id) {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update(int $id, string $name, string $contact, string $address): bool {
        $stmt = $this->pdo->prepare("UPDATE customers SET name=?, contact=?, address=? WHERE id=?");
        return $stmt->execute([$name, $contact, $address, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM customers WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }
}