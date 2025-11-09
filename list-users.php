<?php
// 1. Connect to MySQL
$conn = new mysqli("localhost", "root", "", "john_dv");

// 2. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Fetch data
$sql = "SELECT id, email, passowrd, message, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    table {
      width: 100%;
      max-width: 800px;
      margin: 20px auto;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #007BFF;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .no-records {
      text-align: center;
      color: #777;
    }
  </style>
</head>
<body>

<h2>User Submissions</h2>


<a href="http://localhost/john/index.php">Add New User</a>

<table>
  <tr>
    <th>ID</th>
    <th>Email</th>
    <th>Password</th>
    <th>Message</th>
    <th>Created At</th>
    <th>Action</th>
  </tr>

  <?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['passowrd']); ?></td>
        <td><?php echo htmlspecialchars($row['message']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        <td> <a href="http://localhost/john/delete-user.php?id=<?php echo $row['id']; ?>">Delete</a> </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr>
      <td colspan="5" class="no-records">No users found.</td>
    </tr>
  <?php endif; ?>

</table>

</body>
</html>

<?php
$conn->close();
?>
