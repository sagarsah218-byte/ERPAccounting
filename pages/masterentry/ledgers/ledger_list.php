<?php
// ledger_manage.php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pms';
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




// Handle Delete (if requested)
if (isset($_POST['delete_id'])) {
  $del_id = (int)$_POST['delete_id'];
  $stmt = $conn->prepare("DELETE FROM ledgers WHERE id = ?");
  $stmt->bind_param("i", $del_id);
  $stmt->execute();
  echo "<script>alert('Ledger Deleted Successfully'); window.location.href='ledger_list.php';</script>";
  exit;
}

// Handle Add/Edit form submission
if (isset($_POST['form_submit'])) {
  $edit_id = $_POST['id'] ?? null;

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

  if ($edit_id) {
    $stmt = $conn->prepare("UPDATE ledgers SET name=?, alias=?, name_unicode=?, group_id=?, subgroup_id=?, pan_no=?, code=?, acc_code=?, agent=?, category=?, warning_type=?, credit_limit=?, credit_days=?, interest_rate=? WHERE id=?");
    $stmt->bind_param("sssiiisssssiddi", $name, $alias, $name_unicode, $group_id, $subgroup_id, $pan_no, $code, $acc_code, $agent, $category, $warning_type, $credit_limit, $credit_days, $interest_rate, $edit_id);
    $stmt->execute();
    echo "<script>alert('Ledger Updated Successfully'); window.location.href='ledger_list.php';</script>";
    exit;
  } else {
    $stmt = $conn->prepare("INSERT INTO ledgers (name, alias, name_unicode, group_id, subgroup_id, pan_no, code, acc_code, agent, category, warning_type, credit_limit, credit_days, interest_rate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiiisssssidd", $name, $alias, $name_unicode, $group_id, $subgroup_id, $pan_no, $code, $acc_code, $agent, $category, $warning_type, $credit_limit, $credit_days, $interest_rate);
    $stmt->execute();
    echo "<script>alert('Ledger Saved Successfully'); window.location.href='ledger_list.php';</script>";
    exit;
  }
}

// For the ledger list inside modal, we handle optional search filters via GET parameters
$search_name = $_GET['modal_search_name'] ?? '';
$search_code = $_GET['modal_search_code'] ?? '';

$sql = "SELECT l.*, ag.group_name, sg.subgroup_name FROM ledgers l
LEFT JOIN account_groups ag ON l.group_id = ag.id
LEFT JOIN account_subgroups sg ON l.subgroup_id = sg.id WHERE 1 ";

$params = [];
$types = "";

if ($search_name !== '') {
  $sql .= " AND l.name LIKE ? ";
  $params[] = "%$search_name%";
  $types .= "s";
}

if ($search_code !== '') {
  $sql .= " AND l.code LIKE ? ";
  $params[] = "%$search_code%";
  $types .= "s";
}

$sql .= " ORDER BY l.id DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$ledgers = $stmt->get_result();

$allLedgers = [];
$ledgers->data_seek(0);
while ($row = $ledgers->fetch_assoc()) {
  $allLedgers[$row['id']] = $row;
}

// For filling form on main page, no ledger list is shown initially
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Ledger Management with Popup Search</title>
  <!-- Use Bootstrap 5 only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
    body {
      background-color: #f1f3f5;
      padding: 20px;
    }
    .navbar {
      margin-bottom: 20px;
    }
    .btn-group .btn {
      min-width: 100px;
    }
    .card {
      border: 1px solid #dee2e6;
    }
    .modal-xl {
      max-width: 95% !important;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded px-3">
  <a class="navbar-brand fw-bold" href="#">📘 Ledger Manager</a>
  <div class="ms-auto btn-group">
    <button class="btn btn-success" id="btnNew"><i class="bi bi-file-earmark-plus"></i> New</button>
    <button class="btn btn-primary" id="btnEdit"><i class="bi bi-pencil-square"></i> Edit</button>
    <button class="btn btn-danger" id="btnDelete"><i class="bi bi-trash"></i> Delete</button>
    <button class="btn btn-info text-white" id="btnSearch"><i class="bi bi-search"></i> Search</button>
  </div>
</nav>

<div class="card">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0" id="formTitle">Add New Ledger</h5>
  </div>
  <div class="card-body">
    <form method="POST" id="ledgerForm">
      <input type="hidden" name="id" id="form_id">
      <input type="hidden" name="form_submit" value="1">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name *</label>
          <input type="text" name="name" id="form_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Alias</label>
          <input type="text" name="alias" id="form_alias" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Name (Unicode)</label>
          <input type="text" name="name_unicode" id="form_name_unicode" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Account Group *</label>
          <select name="group_id" id="form_group_id" class="form-select" required>
            <option value="">-- Select Group --</option>
            <?php
            $groups = $conn->query("SELECT id, group_name FROM account_groups ORDER BY group_name");
            while ($g = $groups->fetch_assoc()):
            ?>
              <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['group_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Sub Group</label>
          <select name="subgroup_id" id="form_subgroup_id" class="form-select">
            <option value="">-- Select Sub Group --</option>
            <?php
            $subgroups = $conn->query("SELECT id, subgroup_name FROM account_subgroups ORDER BY subgroup_name");
            while ($s = $subgroups->fetch_assoc()):
            ?>
              <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['subgroup_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">PAN No</label>
          <input type="text" name="pan_no" id="form_pan_no" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Code</label>
          <input type="text" name="code" id="form_code" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Account Code</label>
          <input type="text" name="acc_code" id="form_acc_code" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Agent</label>
          <input type="text" name="agent" id="form_agent" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Category</label>
          <select name="category" id="form_category" class="form-select">
            <option value="">-- Select Category --</option>
            <option value="onther">Other</option>
            <option value="Customer">Customer</option>
            <option value="Supplier">Vendor</option>
            <option value="Customer/Vendor">Customer/Vendor</option>
            <option value="Cash">Cash</option>
             <option value="Bank">Bank</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Warning Type</label>
          <select name="warning_type" id="form_warning_type" class="form-select">
            <option value="">-- Select Warning Type --</option>
            <option value="Soft">Soft</option>
            <option value="Hard">Hard</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Credit Limit</label>
          <input type="number" step="0.01" name="credit_limit" id="form_credit_limit" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Credit Days</label>
          <input type="number" name="credit_days" id="form_credit_days" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Interest Rate (%)</label>
          <input type="number" step="0.01" name="interest_rate" id="form_interest_rate" class="form-control">
        </div>
      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-success" id="formSubmitBtn">Save</button>
        <button type="button" class="btn btn-secondary" id="btnCancel">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Ledger Modal (search) -->
<div class="modal fade" id="ledgerModal" tabindex="-1" aria-labelledby="ledgerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Search and Select Ledger</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="modalCloseBtn"></button>
      </div>
      <div class="modal-body">
        <form id="modalSearchForm" method="GET" class="row gy-2 gx-3 align-items-center mb-3" action="ledger_manage.php">
          <input type="hidden" name="modal_search_trigger" value="1">
          <div class="col-auto">
            <input type="text" name="modal_search_name" placeholder="Ledger Name" class="form-control" value="<?= htmlspecialchars($search_name) ?>">
          </div>
          <div class="col-auto">
            <input type="text" name="modal_search_code" placeholder="Ledger Code" class="form-control" value="<?= htmlspecialchars($search_code) ?>">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
          </div>
        </form>

        <div class="table-responsive">
          <form id="modalLedgerListForm">
            <table class="table table-bordered table-hover">
              <thead class="table-dark">
                <tr>
                  <th>Select</th>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Code</th>
                  <th>Group</th>
                  <th>Subgroup</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($allLedgers) === 0): ?>
                  <tr><td colspan="6" class="text-center">No ledgers found.</td></tr>
                <?php else: ?>
                  <?php foreach ($allLedgers as $row): ?>
                    <tr>
                      <td><input type="radio" name="modal_selected_ledger" value="<?= $row['id'] ?>"></td>
                      <td><?= $row['id'] ?></td>
                      <td><?= htmlspecialchars($row['name']) ?></td>
                      <td><?= htmlspecialchars($row['code']) ?></td>
                      <td><?= htmlspecialchars($row['group_name'] ?? '') ?></td>
                      <td><?= htmlspecialchars($row['subgroup_name'] ?? '') ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="modalSelectBtn" class="btn btn-primary">Select</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>
<!-- Bootstrap and jQuery scripts -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js" ></script>

<script>
  const ledgers = <?= json_encode($allLedgers) ?>;

  function clearForm() {
    document.getElementById('form_id').value = '';
    document.getElementById('form_name').value = '';
    document.getElementById('form_alias').value = '';
    document.getElementById('form_name_unicode').value = '';
    document.getElementById('form_group_id').value = '';
    document.getElementById('form_subgroup_id').value = '';
    document.getElementById('form_pan_no').value = '';
    document.getElementById('form_code').value = '';
    document.getElementById('form_acc_code').value = '';
    document.getElementById('form_agent').value = '';
    document.getElementById('form_category').value = '';
    document.getElementById('form_warning_type').value = '';
    document.getElementById('form_credit_limit').value = '';
    document.getElementById('form_credit_days').value = '';
    document.getElementById('form_interest_rate').value = '';
  }

  function fillForm(data) {
    document.getElementById('form_id').value = data.id || '';
    document.getElementById('form_name').value = data.name || '';
    document.getElementById('form_alias').value = data.alias || '';
    document.getElementById('form_name_unicode').value = data.name_unicode || '';
    document.getElementById('form_group_id').value = data.group_id || '';
    document.getElementById('form_subgroup_id').value = data.subgroup_id || '';
    document.getElementById('form_pan_no').value = data.pan_no || '';
    document.getElementById('form_code').value = data.code || '';
    document.getElementById('form_acc_code').value = data.acc_code || '';
    document.getElementById('form_agent').value = data.agent || '';
    document.getElementById('form_category').value = data.category || '';
    document.getElementById('form_warning_type').value = data.warning_type || '';
    document.getElementById('form_credit_limit').value = data.credit_limit || '';
    document.getElementById('form_credit_days').value = data.credit_days || '';
    document.getElementById('form_interest_rate').value = data.interest_rate || '';
  }

  // New button
  document.getElementById('btnNew').addEventListener('click', () => {
    clearForm();
    document.getElementById('formTitle').innerText = 'Add New Ledger';
    document.getElementById('formSubmitBtn').innerText = 'Save';
  });

  // Delete button
  document.getElementById('btnDelete').addEventListener('click', () => {
    const ledgerId = document.getElementById('form_id').value;
    if (!ledgerId) {
      alert('Please select or open a ledger to delete.');
      return;
    }
    if (confirm('Are you sure you want to delete this ledger?')) {
      // Create a form and submit delete
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'ledger_manage.php';
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'delete_id';
      input.value = ledgerId;
      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }
  });

  // Edit button opens modal for selection
  document.getElementById('btnEdit').addEventListener('click', () => {
    $('#ledgerModal').modal('show');
  });

  // Search button also opens modal
  document.getElementById('btnSearch').addEventListener('click', () => {
    $('#ledgerModal').modal('show');
  });

  // Cancel button in form hides form or clears it
  document.getElementById('btnCancel').addEventListener('click', () => {
    clearForm();
  });

  // When modal "Select" clicked: fill form with selected ledger and close modal
  document.getElementById('modalSelectBtn').addEventListener('click', () => {
    const selectedRadio = document.querySelector('input[name="modal_selected_ledger"]:checked');
    if (!selectedRadio) {
      alert('Please select a ledger.');
      return;
    }
    const ledgerId = selectedRadio.value;
    if (ledgers[ledgerId]) {
      fillForm(ledgers[ledgerId]);
      document.getElementById('formTitle').innerText = 'Edit Ledger';
      document.getElementById('formSubmitBtn').innerText = 'Update';
      $('#ledgerModal').modal('hide');
    } else {
      alert('Ledger data not found.');
    }
  });

  // Optional: Reset form title & button on modal close
  $('#ledgerModal').on('hidden.bs.modal', function () {
    if (!document.getElementById('form_id').value) {
      document.getElementById('formTitle').innerText = 'Add New Ledger';
      document.getElementById('formSubmitBtn').innerText = 'Save';
    }
  });
</script>

</body>
</html>
