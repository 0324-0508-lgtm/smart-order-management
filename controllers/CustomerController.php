<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Customer.php';

$customer = new Customer();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $name    = trim($_POST['name'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $address = trim($_POST['address'] ?? '');
        if ($name && $contact) {
            $customer->create($name, $contact, $address);
            $_SESSION['success'] = 'Customer added successfully.';
        } else {
            $_SESSION['error'] = 'Name and contact are required.';
        }
        header('Location: ../views/customers.php');
        exit;

    case 'update':
        $id      = (int)($_POST['id'] ?? 0);
        $name    = trim($_POST['name'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $address = trim($_POST['address'] ?? '');
        if ($id && $name) {
            $customer->update($id, $name, $contact, $address);
            $_SESSION['success'] = 'Customer updated.';
        }
        header('Location: ../views/customers.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $customer->delete($id);
            $_SESSION['success'] = 'Customer deleted.';
        }
        header('Location: ../views/customers.php');
        exit;

    default:
        header('Location: ../views/customers.php');
        exit;
}
