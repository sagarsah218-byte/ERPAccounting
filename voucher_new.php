<?php
require_once 'config.php';
require_login();
if (empty($_SESSION['company_db'])) { header('Location: companies_list.php'); exit; }
$db = pdo($_SESSION['company_db']);

$ledgers = $db->query("SELECT id, ledger_name FROM ledger ORDER BY ledger_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $no   = trim($_POST['voucher_no'] ?? '');
    $date = $_POST['voucher_date'] ?? date('Y-m-d');
    $type = $_POST['voucher_type'] ?? 'JOURNAL';
    $nar  = trim($_POST['narration'] ?? '');
    $dr_ledger = (int)($_POST['dr_ledger'] ?? 0);
    $cr_ledger = (int)($_POST['cr_ledger'] ?? 0);
    $amount    = (float)($_POST['amount'] ?? 0);

    $db->beginTransaction();
    try {
        $ins = $db->prepare("INSERT INTO vouchers(voucher_no,voucher_type,voucher_date,narration,total_amount) VALUES(?,?,?,?,?)");
        $ins->execute([$no,$type,$date,$nar,$amount]);
        $vid = (int)$db->lastInsertId();

        $line = $db->prepare("INSERT INTO voucher_lines(voucher_id,ledger_id,dr_amount,cr_amount) VALUES(?,?,?,?)");
        $line->execute([$vid,$dr_ledger,$amount,0]);
        $line->execute([$vid,$cr_ledger,0,$amount]);

        $db->commit();
        echo "✅ Voucher saved. <a href='companies_list.php'>Back</a>";
    } catch(Throwable $e) {
        $db->rollBack();
        echo "❌ ".$e->getMessage();
    }
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>New Voucher</title></head>
<body>
<p>Company: <b><?php echo htmlspecialchars($_SESSION['company_db']); ?></b></p>
<form method="post">
  <label>No*</label><input name="voucher_no" required><br><br>
  <label>Date*</label><input type="date" name="voucher_date" value="<?php echo date('Y-m-d'); ?>" required><br><br>
  <label>Type</label>
  <select name="voucher_type">
    <option>JOURNAL</option><option>PAYMENT</option><option>RECEIPT</option>
    <option>CONTRA</option><option>SALES</option><option>PURCHASE</option>
  </select><br><br>
  <label>Narration</label><input name="narration"><br><br>

  <label>Debit Ledger*</label>
  <select name="dr_ledger" required>
    <?php foreach($ledgers as $l){ echo "<option value='{$l['id']}'>".htmlspecialchars($l['ledger_name'])."</option>"; } ?>
  </select><br><br>

  <label>Credit Ledger*</label>
  <select name="cr_ledger" required>
    <?php foreach($ledgers as $l){ echo "<option value='{$l['id']}'>".htmlspecialchars($l['ledger_name'])."</option>"; } ?>
  </select><br><br>

  <label>Amount*</label><input type="number" name="amount" step="0.01" required><br><br>

  <button type="submit">Save</button>
  <a href="companies_list.php">Back</a>
</form>
</body></html>
