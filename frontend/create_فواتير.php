**create_فواتير.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and footer
include 'header.php';
include 'footer.php';

// Get module slug
$mod_slug = 'فواتير';

// Get form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    // Check if form data is valid
    if (!empty($name) && !empty($description) && !empty($amount) && !empty($date)) {
        // Create new record
        $data = array(
            'name' => $name,
            'description' => $description,
            'amount' => $amount,
            'date' => $date
        );

        // Send AJAX request to backend
        $ajax_url = '../backend/فواتير.php';
        $ajax_data = array(
            'action' => 'create',
            'data' => $data
        );

        // Send AJAX request
        $ajax_response = send_ajax_request($ajax_url, $ajax_data);

        // Check if AJAX request was successful
        if ($ajax_response['success']) {
            // Redirect back to list page
            header('Location: list_' . $mod_slug . '.php');
            exit;
        } else {
            // Display error message
            echo '<div class="bg-red-500 text-white p-4 mb-4 rounded-lg">' . $ajax_response['message'] . '</div>';
        }
    } else {
        // Display error message
        echo '<div class="bg-red-500 text-white p-4 mb-4 rounded-lg">Please fill in all fields.</div>';
    }
}

// Display form
?>
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Create New فواتير</h1>
    <form id="create-form" class="bg-white p-4 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full h-20"></textarea>
        </div>
        <div class="mb-4">
            <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount:</label>
            <input type="number" id="amount" name="amount" class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full" required>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
            <input type="date" id="date" name="date" class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full" required>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
</div>

<script>
    // Send AJAX request to backend
    function send_ajax_request(url, data) {
        $.ajax({
            type: 'POST',
            url: url,
            data: data,
            success: function(response) {
                return response;
            },
            error: function(xhr, status, error) {
                return { success: false, message: 'Error creating new record.' };
            }
        });
    }

    // Submit form using AJAX
    $('#create-form').submit(function(event) {
        event.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/فواتير.php',
            data: formData,
            success: function(response) {
                if (response.success) {
                    window.location.href = 'list_' + '<?php echo $mod_slug; ?>' + '.php';
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Error creating new record.');
            }
        });
    });
</script>


**backend/فواتير.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get module slug
$mod_slug = 'فواتير';

// Check if form data was sent
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    // Get form data
    $data = $_POST['data'];

    // Create new record
    $new_record = array(
        'name' => $data['name'],
        'description' => $data['description'],
        'amount' => $data['amount'],
        'date' => $data['date']
    );

    // Insert new record into database
    // Replace this with your actual database insertion code
    $insert_query = "INSERT INTO $mod_slug (name, description, amount, date) VALUES (:name, :description, :amount, :date)";
    $insert_stmt = $pdo->prepare($insert_query);
    $insert_stmt->execute($new_record);

    // Return success response
    echo json_encode(array('success' => true, 'message' => 'New record created successfully.'));
} else {
    // Return error response
    echo json_encode(array('success' => false, 'message' => 'Error creating new record.'));
}