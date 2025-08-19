<?php include('../php/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>User Control</title>
  <link rel='stylesheet' href='../css/style.css'>
  <style>
    table {
      width: 90%%;
      border-collapse: collapse;
      margin: 20px auto;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #f4f4f4;
    }
    a.button {
      padding: 6px 12px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
    a.button:hover {
      background: #0056b3;
    }
    .add-user {
      display: block;
      width: 150px;
      margin: 20px auto;
      text-align: center;
    }
  </style>
</head>
<body>
  <h2 style="text-align: center;">User List</h2>
  <a href='add_user.php' class='button add-user'>Add New User</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
    <?php
      $result = mysqli_query($conn, "SELECT * FROM users");
      while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . $row['name'] . '</td>';
        echo '<td>' . $row['email'] . '</td>';
        echo '<td>' . $row['role'] . '</td>';
        echo '<td>
          <a class="button" href="edit_user.php?id=' . $row['id'] . '">Edit</a>
          <a class="button" href="delete_user.php?id=' . $row['id'] . '" onclick="return confirm('Are you sure?')">Delete</a>
        </td>';
        echo '</tr>';
      }
    ?>
  </table>
</body>
</html>
