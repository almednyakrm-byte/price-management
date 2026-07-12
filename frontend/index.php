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
    <title>إدارة الأسعار</title>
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
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">إدارة الأسعار</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم</h2>
            <div class="flex justify-between items-center mb-4">
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي الموردين</h3>
                    <p id="total-suppliers" class="text-lg"></p>
                </div>
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي المنتجات</h3>
                    <p id="total-products" class="text-lg"></p>
                </div>
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">إجمالي الفواتير</h3>
                    <p id="total-invoices" class="text-lg"></p>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">أعلى الموردين</h3>
                    <p id="top-supplier" class="text-lg"></p>
                </div>
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">أعلى المنتجات</h3>
                    <p id="top-product" class="text-lg"></p>
                </div>
                <div class="bg-emerald-600 text-white p-2 rounded">
                    <h3 class="text-lg font-bold">أعلى الفواتير</h3>
                    <p id="top-invoice" class="text-lg"></p>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='suppliers.php'">إدارة الموردين</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='products.php'">إدارة المنتجات</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='invoices.php'">إدارة الفواتير</button>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-suppliers').innerText = data.total_suppliers;
                document.getElementById('total-products').innerText = data.total_products;
                document.getElementById('total-invoices').innerText = data.total_invoices;
                document.getElementById('top-supplier').innerText = data.top_supplier;
                document.getElementById('top-product').innerText = data.top_product;
                document.getElementById('top-invoice').innerText = data.top_invoice;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: Replace `api/stats.php` with the actual URL of your backend API that returns the statistics data.

Also, make sure to create a `logout.php` file to handle the logout functionality.

This code uses Tailwind CSS for styling and makes API calls to fetch the statistics data dynamically. The glassmorphism card layout is achieved using CSS.