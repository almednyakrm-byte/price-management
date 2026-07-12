**edit_فواتير.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/فواتير.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Set page title and mod slug
$page_title = 'تعديل فاتورة';
$mod_slug = 'فواتير';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-emerald-600"><?= $page_title ?></h1>
        <form id="edit-form" class="bg-white p-4 mt-4 shadow-md">
            <div class="grid grid-cols-1 gap-4">
                <div class="col-span-1">
                    <label for="name" class="block text-sm font-medium text-gray-700">اسم الفاتورة:</label>
                    <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500" value="<?= $data['name'] ?>">
                </div>
                <div class="col-span-1">
                    <label for="amount" class="block text-sm font-medium text-gray-700">مبلغ الفاتورة:</label>
                    <input type="number" id="amount" name="amount" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500" value="<?= $data['amount'] ?>">
                </div>
                <div class="col-span-1">
                    <label for="date" class="block text-sm font-medium text-gray-700">تاريخ الفاتورة:</label>
                    <input type="date" id="date" name="date" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500" value="<?= $data['date'] ?>">
                </div>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/فواتير.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $mod_slug ?>.php';
                        } else {
                            alert('Error updating record');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/فواتير.php**

<?php
// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
// Replace with your actual database query
$data = array(
    'name' => 'اسم الفاتورة',
    'amount' => 100,
    'date' => '2022-01-01'
);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);