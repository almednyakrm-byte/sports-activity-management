<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Define database table name
$tableName = 'الملاعب';

// Define allowed columns for CRUD operations
$allowedColumns = array('name', 'address', 'capacity');

// Define allowed roles for CRUD operations
$allowedRoles = array('admin', 'moderator');

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user has permission to view data
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Prepare SQL query to select data
    $sql = "SELECT * FROM $tableName";

    // Execute SQL query using PDO
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return data in JSON format
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user has permission to create data
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['address']) || !isset($inputData['capacity'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'], FILTER_SANITIZE_STRING);
    $capacity = filter_var($inputData['capacity'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to insert data
    $sql = "INSERT INTO $tableName (name, address, capacity) VALUES (:name, :address, :capacity)";

    // Execute SQL query using PDO
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->execute();

        // Return inserted data in JSON format
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Data inserted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user has permission to update data
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['address']) || !isset($inputData['capacity'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'], FILTER_SANITIZE_STRING);
    $capacity = filter_var($inputData['capacity'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to update data
    $sql = "UPDATE $tableName SET name = :name, address = :address, capacity = :capacity WHERE id = :id";

    // Execute SQL query using PDO
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->execute();

        // Return updated data in JSON format
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Data updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user has permission to delete data
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to delete data
    $sql = "DELETE FROM $tableName WHERE id = :id";

    // Execute SQL query using PDO
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Return deleted data in JSON format
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Data deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle invalid request method
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
}