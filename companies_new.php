<?php
require_once 'config.php';
require_once __DIR__ . '/schema.php'; 
require_login();

$db = pdo();
$error = '';

// Form values
$name = '';
$initial = '';
$physical_year = '';
$start_date = '';
$end_date = '';
$db_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $initial = $_POST['initial'] ?? '';
    $physical_year = $_POST['physical_year'] ?? null;
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;
    $db_name = $_POST['db_name'] ?? '';
    $created_on = date('Y-m-d H:i:s');

    // Check if db_name already exists
    $check = $db->prepare("SELECT COUNT(*) FROM companies WHERE db_name = ?");
    $check->execute([$db_name]);

    if ($check->fetchColumn() > 0) {
        $error = "❌ Error: DB Name '$db_name' already exists. Please choose a unique one.";
    } else {
        try {
            $db->beginTransaction();

            // 1. Insert into master companies table
            $stmt = $db->prepare("INSERT INTO companies (initial, name, physical_year, start_date, end_date, db_name, created_on)
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$initial, $name, $physical_year, $start_date, $end_date, $db_name, $created_on]);

            // 2. Create new database
            $db_root = pdo_root();
            $db_root->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // 3. Create tables inside new database
            $company_db = pdo($db_name);

            // Execute each SQL statement from schema() separately
            $sqlStatements = explode(';', schema());
            foreach ($sqlStatements as $stmt) {
                $stmt = trim($stmt);
                if (!empty($stmt)) {
                    $company_db->exec($stmt);
                }
            }

            $db->commit();
            header("Location: companies_list.php");
            exit;

        } catch (Exception $e) {
            $db->rollBack();
            $error = "❌ Error creating company and database: " . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add New Company</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* आपकी CSS यहाँ होगा (जैसा आपने दिया है) */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            margin-top: 40px;
            color: #333;
        }
        form {
            width: 420px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 4px;
            font-weight: 600;
            color: #444;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
        }
        button {
            margin-top: 24px;
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
        }
        .back:hover {
            text-decoration: underline;
        }
        .error {
            background-color: #ffe4e4;
            border: 1px solid #ff6b6b;
            color: #b30000;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin: 20px auto;
            width: 420px;
            font-weight: 500;
        }
        @media (max-width: 480px) {
            form, .error {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<h2>➕ Add New Company</h2>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <label>Company Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

    <label>Initial</label>
    <input type="text" name="initial" value="<?= htmlspecialchars($initial) ?>" required>

    <label>Physical Year</label>
    <input type="number" name="physical_year" value="<?= htmlspecialchars($physical_year) ?>">

    <label>Start Date</label>
    <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>">

    <label>End Date</label>
    <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>">

    <label>DB Name</label>
    <input type="text" name="db_name" value="<?= htmlspecialchars($db_name) ?>" required>

    <button type="submit">✅ Add Company</button>
</form>

<a href="companies_list.php" class="back">← Back to Company List</a>

</body>
</html>
