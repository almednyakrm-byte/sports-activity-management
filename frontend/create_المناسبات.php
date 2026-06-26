<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Module slug
$mod_slug = 'المناسبات';

// Page title
$page_title = 'Create ' . $mod_slug;

// Include header
require_once 'header.php';
?>

<main class="md:flex justify-center items-center h-screen">
    <div class="md:w-1/2 lg:w-1/3 xl:w-1/4 p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl text-emerald-600 mb-4"><?= $page_title ?></h2>
        <form id="create-form">
            <div class="mb-4">
                <label for="title" class="block text-sm text-gray-600 mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm text-gray-600 mb-2">Date</label>
                <input type="date" id="date" name="date" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm text-gray-600 mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
            </div>
            <button type="submit" class="w-full py-2 px-4 bg-emerald-600 text-white rounded-lg hover:bg-teal-500 focus:ring-emerald-600 focus:border-emerald-600">Create</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?= $mod_slug ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>