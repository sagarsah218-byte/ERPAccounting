<?php
require_once 'config.php';
require_login();

$db = pdo();
$companies = $db->query("SELECT * FROM companies ORDER BY company_id DESC")->fetchAll();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Companies List</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fc;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin: 30px 0;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto 50px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background-color: #007bff;
            color: #fff;
            position: sticky;
            top: 0;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #eef5ff;
        }

        a.btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
            display: inline-block;
        }

        .edit { background-color: #007bff; }
        .delete { background-color: #dc3545; }

        .edit i, .delete i {
            margin-right: 4px;
        }

        .btn.add {
            background-color: green;
            padding: 10px 16px;
            font-size: 14px;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 8% auto;
            padding: 20px 25px;
            width: 400px;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.95);}
            to {opacity: 1; transform: scale(1);}
        }

        .close {
            position: absolute;
            top: 8px; right: 12px;
            font-size: 20px;
            cursor: pointer;
        }

        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 16px;
            margin-top: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }

        .top-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-bar a {
            margin: 0 auto;
        }
    </style>
</head>

<body>

<h2 style="text-align:center;">Companies</h2>
<p style="text-align: center; margin-bottom: 20px;">
    <a href="companies_new.php" class="btn" style="background-color: green;">➕ Add Company</a>
</p>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Initial</th>
            <th>Company Name</th>
            <th>Physical Year</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>DB Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($companies as $i => $c): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($c['initial']) ?></td>
                <td>
                    <a href="./pages/navbar.php?company_id=<?= $c['company_id'] ?>" style="text-decoration:none;">
                        <?= htmlspecialchars($c['name']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($c['physical_year']) ?></td>
                <td><?= htmlspecialchars($c['start_date']) ?></td>
                <td><?= htmlspecialchars($c['end_date']) ?></td>
                <td><?= htmlspecialchars($c['db_name']) ?></td>
                <td>
                    <a href="#" class="btn edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($c)) ?>)">
    <i class="fa fa-edit"></i> Edit
</a>
<a href="delete_company.php?id=<?= $c['company_id'] ?>" class="btn delete" onclick="return confirm('Are you sure?')">
    <i class="fa fa-trash"></i> Delete
</a>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">×</span>
        <h3>Edit Company</h3>
        <form id="editForm">
            <input type="hidden" name="company_id" id="company_id">
            <label>Name</label>
            <input type="text" name="name" id="name" required>
            <label>Initial</label>
            <input type="text" name="initial" id="initial" required>
            <label>Physical Year</label>
            <input type="number" name="physical_year" id="physical_year">
            <label>Start Date</label>
            <input type="date" name="start_date" id="start_date">
            <label>End Date</label>
            <input type="date" name="end_date" id="end_date">
            <label>DB Name</label>
            <input type="text" name="db_name" id="db_name">
            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>

<script>
function openEditModal(data) {
    document.getElementById('editModal').style.display = 'block';
    document.getElementById('company_id').value = data.company_id;
    document.getElementById('name').value = data.name;
    document.getElementById('initial').value = data.initial;
    document.getElementById('physical_year').value = data.physical_year;
    document.getElementById('start_date').value = data.start_date;
    document.getElementById('end_date').value = data.end_date;
    document.getElementById('db_name').value = data.db_name;
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Submit edit form via AJAX
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('edit_company_ajax.php', {
        method: 'POST',
        body: formData
    }).then(res => res.text())
      .then(response => {
          alert(response);
          closeModal();
          window.location.reload(); // reload to show updated list
      }).catch(err => {
          alert('Error updating company.');
      });
});
</script>

</body>
</html>
