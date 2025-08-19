<?php
require_once 'config.php';
require_once '_company_schema.php';
require_login();

if (!isset($_POST['save'])) { header('Location: companies_new.php'); exit; }

$initial = trim($_POST['initial'] ?? '');
$py      = trim($_POST['physical_year'] ?? '');
$start   = $_POST['start_date'] ?? '';
$end     = $_POST['end_date'] ?? '';
$name    = trim($_POST['name'] ?? '');

if ($initial==='' || $py==='' || $start==='' || $end==='' || $name==='') {
    die("Missing fields.");
}

// Compose DB name e.g. ABC2025
$dbName = preg_replace('/\W+/', '', strtoupper($initial.$py));
if ($dbName === '') die("Invalid DB name.");

// handle logo upload (optional)
$logoPath = null;
if (!empty($_FILES['logo']['name'])) {
    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['png','jpg','jpeg'])) die("Logo must be png/jpg/jpeg");
    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    $safe = $dbName.'_'.time().'.'.$ext;
    $logoPath = 'uploads/'.$safe;
    if (!move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath)) {
        $logoPath = null;
    }
}

$db = pdo(); // PMS

try {
    // 1) Insert into PMS.companies
    $ins = $db->prepare("INSERT INTO companies(initial,name,physical_year,start_date,end_date,db_name,logo_path)
                         VALUES(?,?,?,?,?,?,?)");
    $ins->execute([$initial,$name,$py,$start,$end,$dbName,$logoPath]);
    $companyId = (int)$db->lastInsertId();

    // 2) Give current user access
    $rights = $db->prepare("INSERT INTO user_company_rights(user_id,company_id,can_access) VALUES(?,?,1)");
    $rights->execute([$_SESSION['uid'],$companyId]);

    // 3) Create physical DB and schema
    $root = pdo_root();
    $root->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $companyPdo = pdo($dbName);
    $companyPdo->exec(company_schema_sql());

    echo "✅ Company created with DB <b>{$dbName}</b>.<br><a href='companies_list.php'>Go to list</a>";
} catch (Throwable $e) {
    // rollback: try delete record & database
    try { if (!empty($companyId)) { $db->prepare("DELETE FROM companies WHERE company_id=?")->execute([$companyId]); } } catch(Throwable $x){}
    try { pdo_root()->exec("DROP DATABASE IF EXISTS `{$dbName}`;"); } catch(Throwable $x){}
    http_response_code(500);
    echo "❌ Failed: ".$e->getMessage();
}
