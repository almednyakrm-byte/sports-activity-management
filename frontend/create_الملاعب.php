**create_الملاعب.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $capacity = trim($_POST['capacity']);

    if (!empty($name) && !empty($address) && !empty($capacity)) {
        // Insert new record into database
        $sql = "INSERT INTO الملاعب (name, address, capacity) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $address, $capacity);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_الملاعب.php');
        exit;
    } else {
        // Display error message
        $error = 'Please fill in all fields.';
    }
}

// Include header and navigation
require_once '../includes/header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New الملاعب</h2>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name:</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-teal-500 focus:ring-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="address" class="block text-sm font-bold text-gray-700 mb-2">Address:</label>
                <input type="text" id="address" name="address" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-teal-500 focus:ring-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="capacity" class="block text-sm font-bold text-gray-700 mb-2">Capacity:</label>
                <input type="number" id="capacity" name="capacity" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-teal-500 focus:ring-teal-500" required>
            </div>
            <?php if (isset($error)) : ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-4">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">Create</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/الملاعب.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_الملاعب.php';
                    } else {
                        alert('Error creating new record.');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**Note:** This code assumes you have a database connection established in `../config/db.php` and a `list_الملاعب.php` page to redirect to after creating a new record. Additionally, you'll need to modify the `../backend/الملاعب.php` file to handle the AJAX request and insert the new record into the database.