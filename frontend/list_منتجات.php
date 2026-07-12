**list_منتجات.php**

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
    <title>منتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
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
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="mr-2"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة المنتجات</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_منتجات.php'">إضافة منتج جديد</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchProducts()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">اسم المنتج</th>
                    <th class="border border-gray-300 px-4 py-2">وصف المنتج</th>
                    <th class="border border-gray-300 px-4 py-2">سعر المنتج</th>
                    <th class="border border-gray-300 px-4 py-2">إجراءات</th>
                </tr>
            </thead>
            <tbody id="products-list">
                <?php
                // Fetch products list from backend
                $products = json_decode(file_get_contents('../backend/منتجات.php'), true);
                foreach ($products as $product) {
                    ?>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2"><?= $product['name'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $product['description'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $product['price'] ?></td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="edit_منتجات.php?id=<?= $product['id'] ?>" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(<?= $product['id'] ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        function searchProducts() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/منتجات.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const productsList = document.getElementById('products-list');
                    productsList.innerHTML = '';
                    data.forEach(product => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-300 px-4 py-2">${product.name}</td>
                            <td class="border border-gray-300 px-4 py-2">${product.description}</td>
                            <td class="border border-gray-300 px-4 py-2">${product.price}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="edit_منتجات.php?id=${product.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(${product.id})">حذف</button>
                            </td>
                        `;
                        productsList.appendChild(row);
                    });
                });
        }

        function deleteProduct(id) {
            if (confirm('هل أنت متأكد من حذف المنتج؟')) {
                fetch('../backend/منتجات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف المنتج بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف المنتج');
                    }
                });
            }
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI design with a specific color palette matching the theme. It also includes session validation, a search bar, and AJAX calls to fetch and delete products from the backend.