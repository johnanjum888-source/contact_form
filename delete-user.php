<?php
// 1. Check if 'id' is provided and is numeric
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}

// 2. Sanitize and store the ID
$user_id = (int) $_GET['id'];

// 3. Connect to the database
$conn = new mysqli("localhost", "root", "", "john_dv");

// 4. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 5. Prepare and execute DELETE statement
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    // 6. Redirect back to user list after deletion
    header("Location: list-users.php");
    exit();
} else {
    echo "Error deleting user: " . $stmt->error;
}

// 7. Close connections
$stmt->close();
$conn->close();
?>
