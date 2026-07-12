<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM فواتير');
    $stmt->execute();
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($invoices);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = array('invoice_number', 'invoice_date', 'customer_name', 'total_amount');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Insert new invoice
    $stmt = $pdo->prepare('INSERT INTO فواتير (invoice_number, invoice_date, customer_name, total_amount) VALUES (:invoice_number, :invoice_date, :customer_name, :total_amount)');
    $stmt->bindParam(':invoice_number', $data['invoice_number']);
    $stmt->bindParam(':invoice_date', $data['invoice_date']);
    $stmt->bindParam(':customer_name', $data['customer_name']);
    $stmt->bindParam(':total_amount', $data['total_amount']);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Invoice created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create invoice'));
    }
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = array('invoice_id', 'invoice_number', 'invoice_date', 'customer_name', 'total_amount');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update existing invoice
    $stmt = $pdo->prepare('UPDATE فواتير SET invoice_number = :invoice_number, invoice_date = :invoice_date, customer_name = :customer_name, total_amount = :total_amount WHERE invoice_id = :invoice_id');
    $stmt->bindParam(':invoice_id', $data['invoice_id']);
    $stmt->bindParam(':invoice_number', $data['invoice_number']);
    $stmt->bindParam(':invoice_date', $data['invoice_date']);
    $stmt->bindParam(':customer_name', $data['customer_name']);
    $stmt->bindParam(':total_amount', $data['total_amount']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Invoice updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update invoice'));
    }
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = array('invoice_id');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete existing invoice
    $stmt = $pdo->prepare('DELETE FROM فواتير WHERE invoice_id = :invoice_id');
    $stmt->bindParam(':invoice_id', $data['invoice_id']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Invoice deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete invoice'));
    }
    exit;
}

http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;