<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
  body {
    margin: 0;
    background-color: #1a252f;
    color: #fff;
    font-family: Arial, sans-serif;
  }

  .mega-dropdown-wrapper {
    background-color: #2c3e50;
    padding: 20px;
    border-radius: 8px;
    max-width: 100%;
    overflow-x: auto;
    box-shadow: 0 5px 12px rgba(0,0,0,0.3);
    white-space: nowrap;
  }

  .mega-dropdown {
    display: flex;
    flex-wrap: nowrap;
    gap: 40px;
    min-width: max-content;
  }

  .mega-column {
    flex: 0 0 200px;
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
    padding: 0;
    margin: 0;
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

  .mega-dropdown-wrapper::-webkit-scrollbar {
    height: 6px;
  }

  .mega-dropdown-wrapper::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 4px;
  }
</style>

<body>
    <div class="mega-dropdown-wrapper">
  <div class="mega-dropdown">

    <!-- Transaction -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Transaction</li>
        <li><a href="/PurchaseEntry/PurchaseIndent">Indent</a></li>
        <li><a href="/PurchaseEntry/PurchaseQuotation">Quotation</a></li>
        <li><a href="/PurchaseEntry/PurchaseOrder">Order</a></li>
        <li><a href="/PurchaseEntry/PurchaseChallan">Goods Received Note</a></li>
        <li><a href="/PurchaseEntry/PurchaseInvoice">Invoice</a></li>
        <li><a href="/PurchaseAdditional/Index">Additional Invoice</a></li>
        <li><a href="/PurchaseEntry/PurchaseReturn">Return</a></li>
      </ul>
    </div>

    <!-- Register Report -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Register Report</li>
        <li><a href="/RptRegisterReport/FrmPurchaseOrderRegister">Order Register</a></li>
        <li><a href="/RptRegisterReport/FrmPurchaseChallanRegister">Goods Received Register</a></li>
        <li><a href="/RptRegisterReport/FrmPurchaseInvoiceRegister">Invoice Register</a></li>
        <li><a href="/RptRegisterReport/FrmPurchaseAddRegister">Additional Register</a></li>
        <li><a href="/RptRegisterReport/FrmPurchaseReturnRegister">Return Register</a></li>
        <li><a href="/RptVatRegister/FrmPurchaseVatRegister">Purchase VAT Register</a></li>
        <li><a href="/RptVatRegister/FrmPurchaseReturnVatRegister">Return VAT Register</a></li>
        <li><a href="/ListReport/EntryLogRegister">Entry Log Register</a></li>
      </ul>
    </div>

    <!-- Report -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Report</li>
        <li><a href="/RptAllLedger/Index?Type=Vendor">Vendor/Party Ledger</a></li>
        <li><a href="/RptAgeing/FrmAgeingVendor">Vendor Ageing</a></li>
        <li><a href="/RptRegisterReport/FrmProductCosting">Product Costing</a></li>
        <li><a href="#"><strong>Receipt Payment Register</strong></a></li>
        <li><a href="/RptReceiptPayment/FrmBothReceiptPayment?Type=Vendor">→ Vendor</a></li>
        <li><a href="/RptReceiptPayment/FrmBothReceiptPayment?Type=PaymentBoth">→ Both</a></li>
      </ul>
    </div>

    <!-- Printing -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Printing</li>
        <li><a href="/DocPrinting/Index?Module=PurchaseInvoice">Purchase Bill</a></li>
        <li><a href="/DocPrinting/Index?Module=PurchaseAdditional">Purchase Additional</a></li>
        <li><a href="/DocPrinting/Index?Module=PurchaseOrder">Purchase Order</a></li>
        <li><a href="/DocPrinting/Index?Module=PurchaseReturn">Purchase Return</a></li>
      </ul>
    </div>

    <!-- Setting -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Setting</li>
        <li><a href="/Utility/SystemSetting">System Setting</a></li>
        <li><a href="/Global/ControlValidation">Control Validation</a></li>
        <li><a href="/global/documentnumbering">Document Numbering</a></li>
        <li><a href="/PrintSetting/Index?Module=Purchase">Print Setting</a></li>
      </ul>
    </div>

  </div>
</div>

</body>
</html>