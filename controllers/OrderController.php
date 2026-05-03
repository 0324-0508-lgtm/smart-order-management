<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Order.php';

$order = new Order();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $customerId  = (int)($_POST['customer_id'] ?? 0);
        $productName = trim($_POST['product_name'] ?? '');
        $quantity    = (int)($_POST['quantity'] ?? 1);
        $userId      = (int)$_SESSION['user_id'];

        if ($customerId && $productName && $quantity > 0) {
            $order->create($customerId, $userId, $productName, $quantity);
            $_SESSION['success'] = 'Order created successfully.';
        } else {
            $_SESSION['error'] = 'All fields are required.';
        }
        header('Location: ../views/orders.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $order->delete($id);
            $_SESSION['success'] = 'Order deleted.';
        }
        header('Location: ../views/orders.php');
        exit;

    default:
        header('Location: ../views/orders.php');
        exit;
}
