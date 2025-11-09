<?php
// Uncomment to debug POST data
// print_r($_POST);
// die();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get form data safely
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $message = $_POST['message'] ?? '';

    // 2. Connect to MySQL database (host, user, password, database)
    $conn = new mysqli("localhost", "root", "", "john_dv");

    // 3. Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // 4. Prepare and bind SQL to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (email, passowrd, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $email, $password, $message);

    // 5. Execute
    if ($stmt->execute()) {
        // echo "Thank you for your submission, $email!";
        header("Location: list-users.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    // 6. Close connection
    $stmt->close();
    $conn->close();
}
?>
