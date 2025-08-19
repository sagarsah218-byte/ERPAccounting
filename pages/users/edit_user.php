<?php include('../php/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
  <link rel='stylesheet' href='../css/style.css'>
</head>
<body>
  <h2>Edit User</h2>
  <?php
  $id = $_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
  $row = mysqli_fetch_assoc($result);
  ?>

  <form method='POST' action=''>
    <label>Name:</label><br>
    <input type='text' name='name' value='<?php echo $row['name']; ?>' required><br><br>
    <label>Email:</label><br>
    <input type='email' name='email' value='<?php echo $row['email']; ?>' required><br><br>
    <label>Role:</label><br>
    <input type='text' name='role' value='<?php echo $row['role']; ?>' required><br><br>
    <input type='submit' name='update' value='Update User'>
  </form>

  <?php
  if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id");
    echo "<p>User updated successfully!</p>";
  }
  ?>
</body>
</html>
