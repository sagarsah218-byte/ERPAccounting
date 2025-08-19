<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Finance Mega Dropdown</title>
  <style>
    .mega-dropdown-wrapper {
      background-color: #2c3e50;
      padding: 20px;
      border-radius: 8px;
      max-width: 100%;
      overflow-x: auto;
      box-shadow: 0 5px 12px rgba(0,0,0,0.3);
    }

    .mega-dropdown {
      display: flex;
      justify-content: space-between;
      flex-wrap: nowrap; /* important: keep all columns in a row */
      gap: 40px;
      min-width: 1000px;
    }

    .mega-column {
      flex: 0 0 180px;
    }

    .dropdown-header {
      font-size: 16px;
      font-weight: bold;
      color: #32df41;
      margin-bottom: 10px;
      border-bottom: 2px solid #32df41;
      padding-bottom: 6px;
    }

    .mega-column ul {
      list-style: none;
    }

    .mega-column ul li {
      margin: 6px 0;
    }

    .mega-column ul li a {
      color: #ffffff;
      text-decoration: none;
      font-size: 15px;
      transition: color 0.3s ease;
      display: inline-block;
    }

    .mega-column ul li a:hover {
      color: #f39c12;
      text-decoration: underline;
    }

    /* Optional: scroll for smaller screens */
    @media (max-width: 1100px) {
      .mega-dropdown-wrapper {
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>

  <div class="mega-dropdown-wrapper">
    <div class="mega-dropdown">
      <div class="mega-column">
        <div class="dropdown-header">Provisional</div>
        <ul>
          <li><a href="/financeentry/PDC">PDC</a></li>
        </ul>
      </div>

      <div class="mega-column">
        <div class="dropdown-header">Transaction</div>
        <ul>
          <li><a href="/FinanceEntry/CashBankVoucher">Cash Bank Voucher</a></li>
          <li><a href="/financeentry/journalvoucher">Journal Voucher</a></li>
          <li><a href="/financeentry/debitnote">Debit Note</a></li>
          <li><a href="/financeentry/creditnote">Credit Note</a></li>
        </ul>
      </div>

      <div class="mega-column">
        <div class="dropdown-header">Report</div>
        <ul>
          <li><a href="/rptdaybook">Day Book</a></li>
          <li><a href="/rptcashbankbook">Cash Bank Book</a></li>
          <li><a href="/rptdaybook/frmdaybookregister">Day Book Register</a></li>
          <li><a href="/rptcashbankbook/frmcashbankbooksummary">Cash Bank Summary</a></li>
          <li><a href="/rptcashbankbook/frmcashflowstatement">Cash Flow</a></li>
          <li><a href="/rptjournalbook">Journal Book</a></li>
          <li><a href="/rptcashbankbook/frmbankreconciliation">Bank Reconciliation</a></li>
          <li><a href="/rptallledger?Type=All">All Ledger</a></li>
          <li><a href="/rptallledger/frmbudgetledger?Type=All">Budget Ledger</a></li>
          <li><a href="/rptallledger/frmbranchwiseledger?Type=All">Unitwise Ledger</a></li>
          <li><a href="/rpttrialbalance">Trial Balance</a></li>
          <li><a href="/rptbalancesheet">Balance Sheet</a></li>
          <li><a href="/rptprofitnloss/Index">Profit & Loss</a></li>
          <li><a href="#"><strong>Log Register</strong></a></li>
          <li><a href="/ListReport/LedgerMasterAudit">Ledger Audit</a></li>
          <li><a href="/ListReport/FinanceAuditReport">Finance Audit</a></li>
        </ul>
      </div>

      <div class="mega-column">
        <div class="dropdown-header">Printing</div>
        <ul>
          <li><a href="/DocPrinting/Index?Module=CashBankVoucher">Cash Bank Voucher</a></li>
          <li><a href="/DocPrinting/Index?Module=JournalVoucher">Journal Voucher</a></li>
          <li><a href="#">Debit Note</a></li>
          <li><a href="#">Credit Note</a></li>
          <li><a href="#">PDC</a></li>
        </ul>
      </div>

      <div class="mega-column">
        <div class="dropdown-header">Setting</div>
        <ul>
          <li><a href="/utility/systemsetting">System Setting</a></li>
          <li><a href="/Global/ControlValidation">Control Validation</a></li>
          <li><a href="/global/documentnumbering">Document Numbering</a></li>
          <li><a href="/PrintSetting/Index?Module=Finance">Print Setting</a></li>
        </ul>
      </div>
    </div>
  </div>

</body>
</html>
