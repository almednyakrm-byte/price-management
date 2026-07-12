<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/products' => array('GET', 'POST'),
    '/products/:id' => array('GET', 'PUT', 'DELETE')
);

// Get route and method
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = $route[count($route) - 1];
$method = $_SERVER['REQUEST_METHOD'];

// Check if route and method are valid
if (!isset($routes[$route]) || !in_array($method, $routes[$route])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate and sanitize input data
if ($method == 'POST' || $method == 'PUT') {
    // Validate product data
    $requiredFields = array('name', 'price', 'description');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $input[$field] = trim($input[$field]);
    }
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($method == 'GET') {
    // Get all products
    if ($route == 'products') {
        $stmt = $db->prepare('SELECT * FROM products');
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($products);
    }
    // Get product by ID
    elseif ($route == 'products/:id') {
        $id = (int)explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
        $stmt = $db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($product) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Product not found'));
        }
    }
}

// Handle POST request
elseif ($method == 'POST') {
    // Insert new product
    $stmt = $db->prepare('INSERT INTO products (name, price, description) VALUES (:name, :price, :description)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Product created successfully'));
}

// Handle PUT request
elseif ($method == 'PUT') {
    // Update product by ID
    $id = (int)explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
    $stmt = $db->prepare('UPDATE products SET name = :name, price = :price, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Product updated successfully'));
}

// Handle DELETE request
elseif ($method == 'DELETE') {
    // Delete product by ID
    $id = (int)explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
    $stmt = $db->prepare('DELETE FROM products WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Product deleted successfully'));
}

// Close database connection
$db = null;

?>