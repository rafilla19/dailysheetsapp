<?php
// Database connection settings
$host = 'localhost';
$port = '3310'; // Adjust this if needed
$dbname = 'logbook_dummy';
$username = 'root';
$password = '';

try {
    // Initialize PDO connection
    $db = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => "Connection failed: " . $e->getMessage()]);
    exit;
}

// Check for POST request data
if (isset($_POST['produk']) && isset($_POST['batch_kemas'])) {
    $produk = $_POST['produk'];
    $batch_kemas = $_POST['batch_kemas'];

    // Check if the combination exists in the database
    $query = "SELECT COUNT(*) FROM filling_kemas WHERE produk = :produk AND batch_kemas = :batch_kemas";
    $stmt = $db->prepare($query);
    $stmt->execute([':produk' => $produk, ':batch_kemas' => $batch_kemas]);
    $exists = $stmt->fetchColumn();

    // Return a JSON response indicating whether the entry exists
    if ($exists > 0) {
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }
} else {
    // Return an error if the required fields are missing
    echo json_encode(['error' => "Invalid request. Missing required fields."]);
}
?>
