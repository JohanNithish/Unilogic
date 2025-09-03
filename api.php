<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Name = $_POST['name'] ?? null;
    $email = $_POST['email'] ?? null;
    $mobile = $_POST['mobile'] ?? null;
    $message = $_POST['message'] ?? null;

    if ($Name && $email && $mobile && $message) {
        // Database connection
$connection = new mysqli('localhost', 'mistcv87_unilogic_user', 'sce8NWIQJBqT', 'mistcv87_unilogic_db'); // Update credentials

        if ($connection->connect_error) {
            die('Database connection failed: ' . $connection->connect_error);
        }

        // Insert query
        $query = "INSERT INTO api (name, email, mobile, message) 
                  VALUES ('$Name', '$email', '$mobile', '$message')";

        if ($connection->query($query) === TRUE) {
            $status = "success";
            $message = "Data inserted successfully.";
        } else {
            $status = "error";
            $message = "Database error: " . $connection->error;
        }

        $connection->close();
    } else {
        $status = "error";
        $message = "Invalid or missing data.";
    }

    // Respond with JSON
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}
?>
