**list_الفرق.php**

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
    <title>الفرق</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d9488;
        }
        .text-teal-500 {
            color: #0097a7;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-teal-500">مرحباً, <?php echo $_SESSION['username']; ?></span>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">تسجيل خروج</button>
            </div>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl text-teal-500">الفرق</h2>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_الفرق.php'">إضافة جديد</button>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">الاسم</th>
                    <th class="border border-gray-400 p-2">العنوان</th>
                    <th class="border border-gray-400 p-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsContainer = document.getElementById('records');

        function searchRecords() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/الفرق.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    const records = data.records;
                    const html = records.map(record => `
                        <tr>
                            <td class="border border-gray-400 p-2">${record.الاسم}</td>
                            <td class="border border-gray-400 p-2">${record.العنوان}</td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_الفرق.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `).join('');
                    recordsContainer.innerHTML = html;
                })
                .catch(error => console.error(error));
            } else {
                fetch('../backend/الفرق.php')
                .then(response => response.json())
                .then(data => {
                    const records = data.records;
                    const html = records.map(record => `
                        <tr>
                            <td class="border border-gray-400 p-2">${record.الاسم}</td>
                            <td class="border border-gray-400 p-2">${record.العنوان}</td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_الفرق.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `).join('');
                    recordsContainer.innerHTML = html;
                })
                .catch(error => console.error(error));
            }
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                fetch('../backend/الفرق.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        searchRecords();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        searchRecords();
    </script>
</body>
</html>

**Note:** This code assumes that you have a backend script (`../backend/الفرق.php`) that handles GET and DELETE requests for the `الفرق` module. The backend script should return JSON data in the following format:
json
{
    "records": [
        {
            "id": 1,
            "الاسم": "اسم السجل",
            "العنوان": "عنوان السجل"
        },
        {
            "id": 2,
            "الاسم": "اسم السجل الثاني",
            "العنوان": "عنوان السجل الثاني"
        }
    ]
}

For DELETE requests, the backend script should return a JSON object with a `success` property indicating whether the deletion was successful or not:
json
{
    "success": true
}