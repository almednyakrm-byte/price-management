<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['email']) && !isset($input['phone'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all suppliers
if (isset($input['action']) && $input['action'] == 'get_all') {
    $stmt = $db->prepare('SELECT * FROM موردين');
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($suppliers);
    exit;
}

// GET supplier by ID
if (isset($input['action']) && $input['action'] == 'get_by_id') {
    $stmt = $db->prepare('SELECT * FROM موردين WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($supplier) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($supplier);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Supplier not found']);
    }
    exit;
}

// POST create supplier
if (isset($input['action']) && $input['action'] == 'create') {
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    $stmt = $db->prepare('INSERT INTO موردين (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->bindParam(':phone', $input['phone']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier created successfully']);
    exit;
}

// PUT update supplier
if (isset($input['action']) && $input['action'] == 'update') {
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $db->prepare('UPDATE موردين SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->bindParam(':phone', $input['phone']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier updated successfully']);
    exit;
}

// DELETE supplier
if (isset($input['action']) && $input['action'] == 'delete') {
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $db->prepare('DELETE FROM موردين WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier deleted successfully']);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not found']);
exit;

?>