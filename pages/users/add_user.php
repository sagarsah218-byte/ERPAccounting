<?php include('../php/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add User</title>
  <link rel='stylesheet' href='../css/style.css'>
</head>
<body>
  <h2>Add User</h2>
  <form method='POST' action=''>
    <label>Name:</label><br>
    <input type='text' name='name' required><br><br>
    <label>Email:</label><br>
    <input type='email' name='email' required><br><br>
    <label>Role:</label><br>
    <input type='text' name='role' required><br><br>
    <input type='submit' name='submit' value='Add User'>
  </form>

  <?php
  if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $query = "INSERT INTO users (name, email, role) VALUES ('$name', '$email', '$role')";
    mysqli_query($conn, $query);
    echo "<p>User added successfully!</p>";
  }
  ?>
</body>
</html>
