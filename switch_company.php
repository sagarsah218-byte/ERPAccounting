<?php
require_once 'config.php';
require_login();

$cdb = preg_replace('/\W+/', '', $_GET['c'] ?? '');
if ($cdb==='') { header('Location: companies_list.php'); exit; }

// verify current user has access to this company
$pms = pdo();
$stmt = $pms->prepare("SELECT company_id FROM companies WHERE db_name=?");
$stmt->execute([$cdb]);
$company = $stmt->fetch();
if (!$company) { header('Location: companies_list.php'); exit; }

$chk = $pms->prepare("SELECT 1 FROM user_company_rights WHERE user_id=? AND company_id=? AND can_access=1");
$chk->execute([$_SESSION['uid'],$company['company_id']]);
if (!$chk->fetch()) { header('Location: companies_list.php'); exit; }

$_SESSION['company_db'] = $cdb;
header('Location: companies_list.php'); exit;
