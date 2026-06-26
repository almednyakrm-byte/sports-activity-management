<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get all events
    $stmt = $pdo->prepare('SELECT * FROM المناسبات');
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return events
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($input['title']) || !isset($input['description']) || !isset($input['date'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $title = htmlspecialchars($input['title']);
    $description = htmlspecialchars($input['description']);
    $date = htmlspecialchars($input['date']);

    // Insert new event
    $stmt = $pdo->prepare('INSERT INTO المناسبات (title, description, date) VALUES (:title, :description, :date)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':date', $date);
    $stmt->execute();

    // Return new event
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event created successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['title']) || !isset($input['description']) || !isset($input['date'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);
    $title = htmlspecialchars($input['title']);
    $description = htmlspecialchars($input['description']);
    $date = htmlspecialchars($input['date']);

    // Update event
    $stmt = $pdo->prepare('UPDATE المناسبات SET title = :title, description = :description, date = :date WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':date', $date);
    $stmt->execute();

    // Return updated event
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);

    // Delete event
    $stmt = $pdo->prepare('DELETE FROM المناسبات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return deleted event
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event deleted successfully']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;