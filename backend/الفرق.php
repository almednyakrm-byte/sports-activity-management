<?php
require_once 'db.php';

// Get the input data from the request body
$input = json_decode(file_get_contents('php://input'), true);

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if the user is an admin
if (isset($input['action']) && in_array($input['action'], ['edit', 'delete'])) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET request
if (isset($input['action']) && $input['action'] == 'get') {
    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('SELECT * FROM الفرق');
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle POST request
if (isset($input['action']) && $input['action'] == 'create') {
    try {
        // Validate and sanitize the input data
        if (!isset($input['name']) || !isset($input['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query
        $stmt = $pdo->prepare('INSERT INTO الفرق (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Return the created ID
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle PUT request
if (isset($input['action']) && $input['action'] == 'update') {
    try {
        // Validate and sanitize the input data
        if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query
        $stmt = $pdo->prepare('UPDATE الفرق SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Return the updated ID
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle DELETE request
if (isset($input['action']) && $input['action'] == 'delete') {
    try {
        // Validate and sanitize the input data
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

        // Prepare the SQL query
        $stmt = $pdo->prepare('DELETE FROM الفرق WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Return the deleted ID
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}