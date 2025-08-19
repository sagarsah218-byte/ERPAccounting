<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fixed Mega Dropdown</title>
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

    /* Scrollbar Styling */
    .mega-dropdown-wrapper::-webkit-scrollbar {
      height: 6px;
    }

    .mega-dropdown-wrapper::-webkit-scrollbar-thumb {
      background-color: #888;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<div class="mega-dropdown-wrapper">
  <div class="mega-dropdown">

    <!-- Transaction -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Transaction</li>
        <li><a href="#">Quotation</a></li>
        <li><a href="#">Order</a></li>
        <li><a href="#">Challan</a></li>
        <li><a href="#">Dispatch</a></li>
        <li><a href="#">Invoice</a></li>
        <li><a href="#">POS Billing</a></li>
        <li><a href="#">POS Lite</a></li>
        <li><a href="#">Return</a></li>
        <li><a href="#">Exp/Brk Return</a></li>
        <li><a href="#">Invoice Cancel</a></li>
      </ul>
    </div>

    <!-- Register Report -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Register Report</li>
        <li><a href="#">Quotation Register</a></li>
        <li><a href="#">Order Register</a></li>
        <li><a href="#">Challan Register</a></li>
        <li><a href="#">Ticket Register</a></li>
        <li><a href="#">Invoice Register</a></li>
        <li><a href="#">Return Register</a></li>
        <li><a href="#">Sales VAT Register</a></li>
        <li><a href="#">Return VAT Register</a></li>
        <li><a href="#">Cancel VAT Register</a></li>
      </ul>
    </div>

    <!-- Report -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Report</li>
        <li><a href="#">Customer Ledger</a></li>
        <li><a href="#">Customer Ageing</a></li>
        <li><a href="#">Unverified OTP</a></li>
        <li><a href="#">Profitability</a></li>
        <li><a href="#">Interest Calculation</a></li>
        <li><a href="#"><strong>Outstanding</strong></a></li>
        <li><a href="#">→ Sales Order</a></li>
        <li><a href="#">→ Customer</a></li>
        <li><a href="#"><strong>Sales Analysis</strong></a></li>
        <li><a href="#">→ Year to Date</a></li>
        <li><a href="#">→ Monthly</a></li>
      </ul>
    </div>

    <!-- Printing -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Printing</li>
        <li><a href="#">Restaurant Bill</a></li>
        <li><a href="#">Sales Quotation</a></li>
        <li><a href="#">Ticket</a></li>
        <li><a href="#">Itemwise Print</a></li>
        <li><a href="#">Jewelry Sales</a></li>
        <li><a href="#">Barcode</a></li>
        <li><a href="#">Sticker Print</a></li>
      </ul>
    </div>

    <!-- Setting -->
    <div class="mega-column">
      <ul>
        <li class="dropdown-header">Setting</li>
        <li><a href="#">System Setting</a></li>
        <li><a href="#">Control Validation</a></li>
        <li><a href="#">Document Numbering</a></li>
        <li><a href="#">Print Setting</a></li>
      </ul>
    </div>

  </div>
</div>

</body>
</html>
