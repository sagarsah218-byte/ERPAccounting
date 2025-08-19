<?php
// db connection using MySQLi

require_once __DIR__ . '/../../config.php';
// Handle API actions for fetch, save (insert/update), delete
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    $action = $_GET['action'];

    if ($action === 'fetch') {
        $result = $conn->query("SELECT * FROM account_groups ORDER BY id DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        exit;
    }

    if ($action === 'save') {
        // Receive JSON POST data
        $data = json_decode(file_get_contents('php://input'), true);

        $groupName = $conn->real_escape_string(trim($data['groupName']));
        $primaryGroup = $conn->real_escape_string(trim($data['primaryGroup']));
        $id = isset($data['id']) ? intval($data['id']) : 0;

        if ($id > 0) {
            // Update existing group
            $stmt = $conn->prepare("UPDATE account_groups SET group_name=?, primary_group=? WHERE id=?");
            $stmt->bind_param("ssi", $groupName, $primaryGroup, $id);
        } else {
            // Insert new group, auto generate code & schedule
            $result = $conn->query("SELECT COUNT(*) AS count FROM account_groups");
            $row = $result->fetch_assoc();
            $count = intval($row['count']) + 1;
            $schedule = $count;
            $code = 'AG-' . str_pad($count, 3, '0', STR_PAD_LEFT);

            $stmt = $conn->prepare("INSERT INTO account_groups (group_name, code, schedule, primary_group) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $groupName, $code, $schedule, $primaryGroup);
        }

        $stmt->execute();
        echo json_encode(['status' => 'success']);
        exit;
    }

    if ($action === 'delete') {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id > 0) {
            $conn->query("DELETE FROM account_groups WHERE id = $id");
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Account Group Master</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    /* --- Styles --- */
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background: #f0f2f5;
    }
    h2 {
      color: #333;
    }
    button, input, select {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }
    button {
      cursor: pointer;
    }
    .btn-add {
      background-color: #28a745;
      color: white;
    }
    .btn-edit {
      background-color: #ffc107;
      color: white;
      margin-right: 5px;
    }
    .btn-delete {
      background-color: #dc3545;
      color: white;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      margin-top: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #343a40;
      color: white;
      user-select: none;
    }
    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content {
      background: white;
      padding: 30px;
      width: 400px;
      border-radius: 10px;
      position: relative;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .modal-content h3 {
      margin-top: 0;
      margin-bottom: 20px;
      font-weight: 600;
      text-align: center;
    }
    .btn-close {
      position: absolute;
      top: 10px; right: 10px;
      background: #ccc;
      border: none;
      border-radius: 50%;
      font-size: 18px;
      padding: 0 10px;
      cursor: pointer;
      line-height: 1;
      transition: background 0.3s ease;
    }
    .btn-close:hover {
      background: #999;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }
    input[type="text"], select {
      width: 100%;
      margin-bottom: 15px;
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      box-sizing: border-box;
    }
  </style>
</head>
<body>

  <h2>Account Group Master</h2>
  <button class="btn-add" onclick="openModal()">+ Add Group</button>

  <table>
    <thead>
      <tr>
        <th>Group Name</th>
        <th>Code</th>
        <th>Schedule</th>
        <th>Primary Group</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="groupTableBody">
      <!-- Rows will be dynamically inserted here -->
    </tbody>
  </table>

  <!-- Modal for Add/Edit -->
  <div class="modal" id="modal">
    <div class="modal-content">
      <button class="btn-close" onclick="closeModal()">×</button>
      <h3 id="formTitle">Add Account Group</h3>
      <form id="groupForm">
        <label for="groupName">Group Name:</label>
        <input type="text" id="groupName" name="groupName" required />

        <label for="primaryGroup">Primary Group:</label>
        <select id="primaryGroup" name="primaryGroup" required>
          <option value="">-- Select --</option>
          <option value="Assets">Assets</option>
          <option value="Liabilities">Liabilities</option>
          <option value="Income">Income</option>
          <option value="Expenditure">Expenditure</option>
        </select>

        <input type="hidden" name="id" id="groupId" />

        <button type="submit" class="btn-add">Save</button>
      </form>
    </div>
  </div>

  <script>
    // Elements
    const modal = document.getElementById('modal');
    const form = document.getElementById('groupForm');
    const tableBody = document.getElementById('groupTableBody');
    const formTitle = document.getElementById('formTitle');
    const groupIdInput = document.getElementById('groupId');

    let editingId = null;

    // Open modal for Add
    function openModal() {
      form.reset();
      editingId = null;
      groupIdInput.value = '';
      formTitle.innerText = 'Add Account Group';
      modal.style.display = 'flex';
    }

    // Close modal
    function closeModal() {
      modal.style.display = 'none';
    }

    // Fetch and display groups
    function fetchGroups() {
      fetch('?action=fetch')
        .then(res => res.json())
        .then(data => {
          tableBody.innerHTML = '';
          if(data.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" style="padding:15px;">No groups found.</td></tr>';
            return;
          }
          data.forEach(group => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
              <td>${escapeHTML(group.group_name)}</td>
              <td>${escapeHTML(group.code)}</td>
              <td>${escapeHTML(group.schedule)}</td>
              <td>${escapeHTML(group.primary_group)}</td>
              <td>${escapeHTML(group.created_at)}</td>
              <td>
                <button class="btn-edit" onclick='editGroup(${JSON.stringify(group)})'>✏️ Edit</button>
                <button class="btn-delete" onclick='deleteGroup(${group.id})'>🗑️ Delete</button>
              </td>
            `;
            tableBody.appendChild(tr);
          });
        });
    }

    // Escape HTML special chars
    function escapeHTML(text) {
      if(!text) return '';
      return text.replace(/[&<>"']/g, function(m) {
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
      });
    }

    // Edit group: fill form and open modal
    function editGroup(group) {
      openModal();
      groupIdInput.value = group.id;
      form.groupName.value = group.group_name;
      form.primaryGroup.value = group.primary_group;
      formTitle.innerText = 'Edit Account Group';
      editingId = group.id;
    }

    // Delete group with confirmation
    function deleteGroup(id) {
      if (!confirm('Are you sure you want to delete this group?')) return;
      fetch(`?action=delete&id=${id}`)
        .then(res => res.json())
        .then(() => fetchGroups());
    }

    // Handle form submit (add or update)
    form.onsubmit = e => {
      e.preventDefault();
      const formData = {
        groupName: form.groupName.value.trim(),
        primaryGroup: form.primaryGroup.value.trim(),
      };
      if (editingId) formData.id = editingId;

      fetch('?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
      })
      .then(res => res.json())
      .then(() => {
        fetchGroups();
        closeModal();
      });
    };

    // Close modal if user clicks outside modal content
    window.onclick = e => {
      if (e.target === modal) closeModal();
    };

    // Initial fetch
    fetchGroups();
  </script>

</body>
</html>
