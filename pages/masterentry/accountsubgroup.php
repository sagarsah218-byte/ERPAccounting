<?php
// db.php connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pms';
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$editData = null;

// Handle Delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM account_subgroups WHERE id = $id");
  echo "<script>alert('Sub Group deleted successfully'); window.location.href='accountsubgroup.php';</script>";
}

// Handle Edit Request
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  $result = $conn->query("SELECT * FROM account_subgroups WHERE id = $id");
  if ($result->num_rows > 0) {
    $editData = $result->fetch_assoc();
  }
}

// Handle Create or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subgroup = trim($_POST['subgroup_name']);
  $groupId = $_POST['group_id'];
  $edit_id = isset($_POST['edit_id']) ? intval($_POST['edit_id']) : 0;

  $check = $conn->prepare("SELECT id FROM account_subgroups WHERE subgroup_name = ? AND group_id = ? AND id != ?");
  $check->bind_param("sii", $subgroup, $groupId, $edit_id);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "<script>alert('Sub Group already exists under this Account Group.');</script>";
  } else {
    if ($edit_id > 0) {
      $stmt = $conn->prepare("UPDATE account_subgroups SET subgroup_name = ?, group_id = ? WHERE id = ?");
      $stmt->bind_param("sii", $subgroup, $groupId, $edit_id);
      $stmt->execute();
      echo "<script>alert('Sub Group Updated Successfully'); window.location.href='accountsubgroup.php';</script>";
    } else {
      $stmt = $conn->prepare("INSERT INTO account_subgroups (subgroup_name, group_id) VALUES (?, ?)");
      $stmt->bind_param("si", $subgroup, $groupId);
      $stmt->execute();
      echo "<script>alert('Sub Group Saved Successfully'); window.location.href='accountsubgroup.php';</script>";
    }
  }
}

// Fetch all groups for dropdown
$groups = $conn->query("SELECT id, group_name FROM account_groups ORDER BY group_name ASC");

// Fetch full report
$report = $conn->query("
  SELECT sg.id, sg.subgroup_name, ag.group_name, ag.primary_group
  FROM account_subgroups sg
  JOIN account_groups ag ON sg.group_id = ag.id
  ORDER BY ag.group_name, sg.subgroup_name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Account Sub Group</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
    }
    .container {
      padding: 40px;
    }
    h2 {
      color: #2c3e50;
    }
    .table-wrapper {
      margin-top: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px;
    }
    th, td {
      padding: 14px 20px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #2c3e50;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      color: white;
    }
    .btn-edit {
      background-color: #007bff;
    }
    .btn-edit:hover {
      background-color: #0056b3;
    }
    .btn-delete {
      background-color: #dc3545;
    }
    .btn-delete:hover {
      background-color: #a71d2a;
    }
    .add-btn {
      padding: 12px 20px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      margin-bottom: 20px;
    }
    .add-btn:hover {
      background-color: #218838;
    }
    .modal {
      display: <?= $editData ? 'block' : 'none' ?>;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
      background-color: #fff;
      margin: 10% auto;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 500px;
      position: relative;
    }
    .modal h3 {
      margin-top: 0;
    }
    .close {
      position: absolute;
      right: 15px;
      top: 15px;
      font-size: 22px;
      color: #aaa;
      cursor: pointer;
    }
    .close:hover {
      color: #000;
    }
    form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    form input[type="text"], select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 4px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }
    form button[type="submit"] {
      margin-top: 20px;
      background-color: #007bff;
      border: none;
      color: white;
      padding: 10px 15px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: 600;
    }
    form button[type="submit"]:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Account Sub Groups</h2>
    <button class="add-btn" onclick="openModal()">+ Add Sub Group</button>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Sub Group Name</th>
            <th>Account Group</th>
            <th>Primary Group</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while($r = $report->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['subgroup_name']) ?></td>
            <td><?= htmlspecialchars($r['group_name']) ?></td>
            <td><?= htmlspecialchars($r['primary_group']) ?></td>
            <td>
              <a href="?edit=<?= $r['id'] ?>" class="btn btn-edit">Edit</a>
              <a href="?delete=<?= $r['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this subgroup?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div id="popupModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3><?= $editData ? 'Edit' : 'Add' ?> Sub Group</h3>
      <form method="POST">
        <label for="subgroup_name">Sub Group Name:</label>
        <input type="text" name="subgroup_name" value="<?= $editData['subgroup_name'] ?? '' ?>" required>

        <label for="group_id">Account Group:</label>
        <select name="group_id" required>
          <option value="">-- Select Group --</option>
          <?php
          $groups2 = $conn->query("SELECT id, group_name FROM account_groups ORDER BY group_name ASC");
          while($row = $groups2->fetch_assoc()):
          ?>
            <option value="<?= $row['id'] ?>" <?= isset($editData) && $editData['group_id'] == $row['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($row['group_name']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <?php if ($editData): ?>
          <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
        <?php endif; ?>

        <button type="submit"><?= $editData ? 'Update' : 'Save' ?></button>
      </form>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('popupModal').style.display = 'block';
    }
    function closeModal() {
      window.location.href = 'accountsubgroup.php';
    }
    window.onclick = function(event) {
      const modal = document.getElementById('popupModal');
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>
</body>
</html>
