<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق لإدارة الأنشطة الرياضية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">تطبيق لإدارة الأنشطة الرياضية</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?= $_SESSION['username'] ?></h2>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المناسبات</h3>
                    <p id="events-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الفرق</h3>
                    <p id="teams-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الملاعب</h3>
                    <p id="fields-count" class="text-lg text-gray-600"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 mb-0">
                <li class="mb-2">
                    <a href="events.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المناسبات</a>
                </li>
                <li class="mb-2">
                    <a href="teams.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">الفرق</a>
                </li>
                <li class="mb-2">
                    <a href="fields.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">الملاعب</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('events-count').textContent = data.events_count;
                document.getElementById('teams-count').textContent = data.teams_count;
                document.getElementById('fields-count').textContent = data.fields_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP file named `api/stats.php` that returns a JSON object with the stats data. You'll need to create this file and implement the API endpoint to fetch the stats data.


<?php
header('Content-Type: application/json');

// Fetch stats data from database or other data source
$events_count = 10;
$teams_count = 20;
$fields_count = 30;

echo json_encode([
    'events_count' => $events_count,
    'teams_count' => $teams_count,
    'fields_count' => $fields_count,
]);
?>


This is a basic example, and you'll need to modify the code to fit your specific requirements and database schema.