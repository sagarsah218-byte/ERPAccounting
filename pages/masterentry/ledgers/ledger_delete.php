<?php
// ledger_delete.php
require_once 'config.php';
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $conn->prepare("DELETE FROM ledgers WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: ledger_list.php");
exit;
