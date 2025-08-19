<?php
require_once 'config.php';
require_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid request');
}

$company_id = (int) $_GET['id'];
$db = pdo();

// Fetch db_name before deleting the company
$stmt = $db->prepare("SELECT db_name FROM companies WHERE company_id = ?");
$stmt->execute([$company_id]);
$company = $stmt->fetch();

if (!$company) {
    die('Company not found.');
}

$db_name = $company['db_name'];

try {
    // Start transaction
    $db->beginTransaction();

    // 1. Delete company from master table
    $deleteStmt = $db->prepare("DELETE FROM companies WHERE company_id = ?");
    $deleteStmt->execute([$company_id]);

    // 2. Drop the associated company database
    $pdo_root = pdo_root();
    $pdo_root->exec("DROP DATABASE IF EXISTS `$db_name`");

    $db->commit();

    // Redirect back to list
    header("Location: companies_list.php");
    exit;
} catch (Exception $e) {
    $db->rollBack();
    die("Error deleting company: " . $e->getMessage());
}
