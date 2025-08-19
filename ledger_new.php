<?php
require_once 'config.php';
require_login();
if (empty($_SESSION['company_db'])) { header('Location: companies_list.php'); exit; }
$db = pdo($_SESSION['company_db']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['ledger_name'] ?? '');
    $grp  = trim($_POST['ledger_group'] ?? 'Sundry Debtors');
    $ob   = (float)($_POST['opening_balance'] ?? 0);
    $dc   = ($_POST['dr_cr'] ?? 'DR') === 'CR' ? 'CR' : 'DR';

    $stmt = $db->prepare("INSERT INTO ledger(ledger_name,ledger_group,opening_balance,dr_cr) VALUES(?,?,?,?)");
    $stmt->execute([$name,$grp,$ob,$dc]);
    echo "✅ Ledger saved. <a href='companies_list.php'>Back</a>";
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>New Ledger</title></head>
<body>
<p>Company: <b><?php echo htmlspecialchars($_SESSION['company_db']); ?></b></p>
<form method="post">
  <label>Name*</label><input name="ledger_name" required><br><br>
  <label>Group</label><input name="ledger_group" value="Sundry Debtors"><br><br>
  <label>Opening Balance</label><input name="opening_balance" type="number" step="0.01" value="0"><br><br>
  <label>DR/CR</label>
  <select name="dr_cr"><option>DR</option><option>CR</option></select><br><br>
  <button type="submit">Save</button>
  <a href="companies_list.php">Back</a>
</form>
</body></html>
