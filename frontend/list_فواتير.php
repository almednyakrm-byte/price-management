**list_فواتير.php**

<?php
// Session validation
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
    <title>فواتير</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">تسجيل خروج</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">فواتير</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_فواتير.php'">إضافة جديد</button>
        <div class="flex justify-between mb-4">
            <input type="search" class="w-full p-2 pl-10 text-lg text-gray-700 bg-gray-100 rounded-l-md" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-r-md" onclick="fetchData()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">رقم الفاتورة</th>
                    <th class="border border-gray-300 p-2">تاريخ الفاتورة</th>
                    <th class="border border-gray-300 p-2">مبلغ الفاتورة</th>
                    <th class="border border-gray-300 p-2">إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be fetched here -->
            </tbody>
        </table>
    </main>
    <script>
        const searchInput = document.querySelector('input[type="search"]');
        const fetchDataButton = document.querySelector('button.bg-teal-500');
        const recordsTable = document.getElementById('records');

        // Fetch data on page load
        fetchData();

        // Search functionality
        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetchDataButton.classList.add('hidden');
                recordsTable.innerHTML = '';
                fetch(`../backend/فواتير.php?search=${searchQuery}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-300 p-2">${record.id}</td>
                                <td class="border border-gray-300 p-2">${record.date}</td>
                                <td class="border border-gray-300 p-2">${record.amount}</td>
                                <td class="border border-gray-300 p-2">
                                    <a href="edit_فواتير.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-900">تعديل</a>
                                    <button class="text-red-500 hover:text-red-900 ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                                </td>
                            `;
                            recordsTable.appendChild(row);
                        });
                    });
            } else {
                fetchDataButton.classList.remove('hidden');
                recordsTable.innerHTML = '';
                fetchData();
            }
        });

        // Fetch data from backend
        function fetchData() {
            fetch('../backend/فواتير.php')
                .then(response => response.json())
                .then(data => {
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-300 p-2">${record.id}</td>
                            <td class="border border-gray-300 p-2">${record.date}</td>
                            <td class="border border-gray-300 p-2">${record.amount}</td>
                            <td class="border border-gray-300 p-2">
                                <a href="edit_فواتير.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-900">تعديل</a>
                                <button class="text-red-500 hover:text-red-900 ml-2" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
        }

        // Delete record
        function deleteRecord(id) {
            if (confirm('هل تريد حذف الفاتورة؟')) {
                fetch(`../backend/فواتير.php?id=${id}`, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            fetchData();
                        } else {
                            alert('حدث خطأ أثناء حذف الفاتورة');
                        }
                    });
            }
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI design with a specific color palette matching the theme. It also includes session validation, a search bar, and AJAX functionality to fetch and delete records from the backend.