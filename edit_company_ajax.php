<?php
require_once 'config.php';
require_login();

$db = pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE companies SET 
        name = ?, 
        initial = ?, 
        physical_year = ?, 
        start_date = ?, 
        end_date = ?, 
        db_name = ?
        WHERE company_id = ?");

    $stmt->execute([
        $_POST['name'],
        $_POST['initial'],
        $_POST['physical_year'],
        $_POST['start_date'],
        $_POST['end_date'],
        $_POST['db_name'],
        $_POST['company_id']
    ]);

    echo "Company updated successfully.";
}
