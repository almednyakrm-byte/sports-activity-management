**edit_المناسبات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المناسبات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data is available
if (!isset($data['id'])) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title
$page_title = 'Edit ' . $data['title'];

// Include header
include 'header.php';
?>

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold leading-tight text-emerald-600 mb-4"><?= $page_title ?></h1>

    <form id="edit-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
            <input type="text" id="title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['title'] ?>">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $data['description'] ?></textarea>
        </div>

        <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update</button>
    </form>
</main>

<script>
    // Fetch existing record details via GET
    fetch('../backend/المناسبات.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get form data
        const formData = new FormData(this);

        // Send AJAX PUT request
        fetch('../backend/المناسبات.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to list page
                    window.location.href = 'list_المناسبات.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/المناسبات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Error: ID not set.';
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID is numeric
if (!is_numeric($id)) {
    http_response_code(400);
    echo 'Error: ID must be numeric.';
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo 'Error: ' . $conn->connect_error;
    exit;
}

// Get existing record details
$stmt = $conn->prepare('SELECT * FROM المناسبات WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if record exists
if ($result->num_rows === 0) {
    http_response_code(404);
    echo 'Error: Record not found.';
    exit;
}

// Fetch record details
$row = $result->fetch_assoc();

// Check if request method is PUT
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get form data
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Update record
    $stmt = $conn->prepare('UPDATE المناسبات SET title = ?, description = ? WHERE id = ?');
    $stmt->bind_param('ssi', $title, $description, $id);
    $stmt->execute();

    // Check if update was successful
    if ($stmt->affected_rows === 1) {
        http_response_code(200);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating record.']);
    }
} else {
    // Return existing record details as JSON
    http_response_code(200);
    echo json_encode($row);
}

// Close connection
$conn->close();
?>