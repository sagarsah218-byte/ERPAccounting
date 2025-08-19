<?php
// ledger_form.php

require_once 'config.php';

$id = $_GET['id'] ?? null;

$name = $alias = $name_unicode = $pan_no = $code = $acc_code = $agent = $category = $warning_type = "";
$group_id = 0;
$subgroup_id = null;
$credit_limit = 0;
$credit_days = 0;
$interest_rate = 0;

if ($id) {
  $stmt = $conn->prepare("SELECT * FROM ledgers WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $ledger = $stmt->get_result()->fetch_assoc();
  if ($ledger) {
    $name = $ledger['name'];
    $alias = $ledger['alias'];
    $name_unicode = $ledger['name_unicode'];
    $group_id = $ledger['group_id'];
    $subgroup_id = $ledger['subgroup_id'];
    $pan_no = $ledger['pan_no'];
    $code = $ledger['code'];
    $acc_code = $ledger['acc_code'];
    $agent = $ledger['agent'];
    $category = $ledger['category'];
    $warning_type = $ledger['warning_type'];
    $credit_limit = $ledger['credit_limit'];
    $credit_days = $ledger['credit_days'];
    $interest_rate = $ledger['interest_rate'];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $alias = $_POST['alias'] ?? '';
  $name_unicode = $_POST['name_unicode'] ?? '';
  $group_id = $_POST['group_id'] ?? 0;
  $subgroup_id = $_POST['subgroup_id'] ?? null;
  $pan_no = $_POST['pan_no'] ?? '';
  $code = $_POST['code'] ?? '';
  $acc_code = $_POST['acc_code'] ?? '';
  $agent = $_POST['agent'] ?? '';
  $category = $_POST['category'] ?? '';
  $warning_type = $_POST['warning_type'] ?? '';
  $credit_limit = $_POST['credit_limit'] ?? 0;
  $credit_days = $_POST['credit_days'] ?? 0;
  $interest_rate = $_POST['interest_rate'] ?? 0;

  if ($id) {
    $stmt = $conn->prepare("UPDATE ledgers SET
      name = ?, alias = ?, name_unicode = ?, group_id = ?, subgroup_id = ?, pan_no = ?, code = ?, acc_code = ?, agent = ?, category = ?, warning_type = ?, credit_limit = ?, credit_days = ?, interest_rate = ?
      WHERE id = ?");
    $stmt->bind_param("sssiiisssssiddi", $name, $alias, $name_unicode, $group_id, $subgroup_id, $pan_no, $code, $acc_code, $agent, $category, $warning_type, $credit_limit, $credit_days, $interest_rate, $id);
    $stmt->execute();
    echo "<script>alert('Ledger Updated Successfully'); window.location.href='ledger_list.php';</script>";
  } else {
    $stmt = $conn->prepare("INSERT INTO ledgers
      (name, alias, name_unicode, group_id, subgroup_id, pan_no, code, acc_code, agent, category, warning_type, credit_limit, credit_days, interest_rate)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiiisssssidd", $name, $alias, $name_unicode, $group_id, $subgroup_id, $pan_no, $code, $acc_code, $agent, $category, $warning_type, $credit_limit, $credit_days, $interest_rate);
    $stmt->execute();
    echo "<script>alert('Ledger Saved Successfully'); window.location.href='ledger_list.php';</script>";
  }
  exit;
}

// Fetch groups and subgroups for dropdowns
$groups = $conn->query("SELECT id, group_name FROM account_groups ORDER BY group_name");
$subgroups = $conn->query("SELECT id, subgroup_name FROM account_subgroups ORDER BY subgroup_name");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= $id ? "Edit" : "Add" ?> Ledger</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      max-width: 860px;
      margin: 60px auto;
      border: none;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.08);
    }
    .card-header {
      background-color: #ffffff;
      padding: 30px 40px;
      border-bottom: 1px solid #dee2e6;
    }
    .card-header h3 {
      margin: 0;
      font-weight: 700;
      color: #343a40;
    }
    .card-body {
      padding: 40px;
    }
    .form-label {
      font-weight: 600;
      color: #495057;
    }
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.15rem rgba(13,110,253,.25);
    }
    .btn-group {
      margin-top: 30px;
      display: flex;
      justify-content: center;
      gap: 20px;
    }
    .btn i {
      margin-right: 6px;
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="card-header text-center">
      <h3><?= $id ? "Edit" : "Add" ?> Ledger</h3>
    </div>
    <div class="card-body">
      <form method="POST" novalidate>

        <div class="row mb-3">
          <div class="col-md-12">
            <label class="form-label">Name *</label>
            <input type="text" name="name" class="form-control" required placeholder="Ledger name" value="<?= htmlspecialchars($name) ?>" />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Alias</label>
            <input type="text" name="alias" class="form-control" placeholder="Optional alias" value="<?= htmlspecialchars($alias) ?>" />
          </div>
          <div class="col-md-6">
            <label class="form-label">Name (Unicode)</label>
            <input type="text" name="name_unicode" class="form-control" placeholder="Unicode name if any" value="<?= htmlspecialchars($name_unicode) ?>" />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Account Group *</label>
            <select name="group_id" class="form-control" required>
              <option value="">-- Select Group --</option>
              <?php while ($g = $groups->fetch_assoc()): ?>
                <option value="<?= $g['id'] ?>" <?= $g['id'] == $group_id ? "selected" : "" ?>><?= htmlspecialchars($g['group_name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Sub Group</label>
            <select name="subgroup_id" class="form-control">
              <option value="">-- Select Sub Group --</option>
              <?php while ($s = $subgroups->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $subgroup_id ? "selected" : "" ?>><?= htmlspecialchars($s['subgroup_name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">PAN No</label>
            <input type="text" name="pan_no" class="form-control" placeholder="PAN number" value="<?= htmlspecialchars($pan_no) ?>" />
          </div>
          <div class="col-md-6">
            <label class="form-label">Code</label>
            <input type="text" name="code" class="form-control" placeholder="Ledger code" value="<?= htmlspecialchars($code) ?>" />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Account Code</label>
            <input type="text" name="acc_code" class="form-control" placeholder="Account code" value="<?= htmlspecialchars($acc_code) ?>" />
          </div>
          <div class="col-md-6">
            <label class="form-label">Agent</label>
            <input type="text" name="agent" class="form-control" placeholder="Agent name" value="<?= htmlspecialchars($agent) ?>" />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Category</label>
            <select name="category" class="form-control">
              <option value="">-- Select Category --</option>
              <option value="Customer" <?= $category == "Customer" ? "selected" : "" ?>>Customer</option>
              <option value="Supplier" <?= $category == "Supplier" ? "selected" : "" ?>>Supplier</option>
              <option value="Employee" <?= $category == "Employee" ? "selected" : "" ?>>Employee</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Warning Type</label>
            <select name="warning_type" class="form-control">
              <option value="">-- Select Warning Type --</option>
              <option value="Soft" <?= $warning_type == "Soft" ? "selected" : "" ?>>Soft</option>
              <option value="Hard" <?= $warning_type == "Hard" ? "selected" : "" ?>>Hard</option>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Credit Limit</label>
            <input type="number" step="0.01" name="credit_limit" class="form-control" placeholder="e.g. 10000.00" value="<?= htmlspecialchars($credit_limit) ?>" />
          </div>
          <div class="col-md-4">
            <label class="form-label">Credit Days</label>
            <input type="number" name="credit_days" class="form-control" placeholder="e.g. 30" value="<?= htmlspecialchars($credit_days) ?>" />
          </div>
          <div class="col-md-4">
            <label class="form-label">Interest Rate (%)</label>
            <input type="number" step="0.01" name="interest_rate" class="form-control" placeholder="e.g. 5.5" value="<?= htmlspecialchars($interest_rate) ?>" />
          </div>
        </div>

        <div class="btn-group">
          <button type="submit" class="btn btn-success"><i class="bi bi-check-circle-fill"></i> <?= $id ? "Update" : "Save" ?></button>
          <a href="ledger_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Back to List</a>
        </div>

      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</body>
</html>
