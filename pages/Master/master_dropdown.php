<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Master Mega Dropdown Popup</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0; padding: 0;
      background: #f0f2f5;
      color: #333;
      overflow: hidden; /* prevent background scroll */
    }

    /* Overlay backdrop */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.55);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      padding: 20px;
      animation: fadeIn 0.3s ease forwards;
    }

    /* Popup container */
    .popup-container {
      background-color: #34495e; /* Same as your .navbar bg */
      color: white;
      width: 95vw;
      max-width: 1100px;
      max-height: 85vh;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.5);
      padding: 30px 40px 40px;
      display: flex;
      gap: 35px;
      overflow-y: auto;
      position: relative;
      flex-wrap: wrap;
    }

    /* Close button top-right */
    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: transparent;
      border: none;
      font-size: 28px;
      color: #f1c40f; /* bright gold */
      cursor: pointer;
      transition: color 0.2s ease;
    }
    .close-btn:hover {
      color: #ffd54f;
    }

    /* Columns styling from your master dropdown */
    .col-sm-2 {
      flex: 1 1 220px;
      min-width: 220px;
      list-style: none;
      padding: 0 10px;
      margin: 0;
      display: flex;
      flex-direction: column;
      border-right: 1px solid #2c3e50; /* subtle vertical separator */
    }
    .col-sm-2:last-child {
      border-right: none;
    }
    .col-sm-2 ul {
      padding: 0;
      margin: 0;
    }
    .col-sm-2 li {
      margin-bottom: 8px;
      font-size: 15px;
      line-height: 1.5;
    }
    .col-sm-2 li a {
      color: #ffffff;
      text-decoration: none;
      transition: color 0.3s ease;
      cursor: pointer;
      display: inline-block;
      padding: 4px 0;
      font-weight: 500;
    }
    .col-sm-2 li a:hover,
    .col-sm-2 li a:focus {
      color: #6139f1;
      text-decoration: underline;
      outline: none;
    }

    .dropdown-header {
      color: #32df41;
      font-weight: 700;
      font-size: 16px;
      margin-bottom: 12px;
      padding-bottom: 4px;
      border-bottom: 2px solid #32df41;
      user-select: none;
    }

    /* Scrollbar styling */
    .popup-container::-webkit-scrollbar {
      width: 8px;
    }
    .popup-container::-webkit-scrollbar-thumb {
      background: #32df41;
      border-radius: 4px;
    }
    .popup-container::-webkit-scrollbar-track {
      background: #2c3e50;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .popup-container {
        flex-direction: column;
        max-height: 90vh;
        padding: 20px;
      }
      .col-sm-2 {
        border-right: none;
        min-width: auto;
        margin-bottom: 25px;
        padding: 0;
      }
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
  </style>
</head>
<body>

<div class="overlay" id="masterPopup">
  <div class="popup-container" role="dialog" aria-modal="true" aria-labelledby="popupTitle">
    <button class="close-btn" aria-label="Close popup" id="closePopup">&times;</button>

    <!-- Chart of Account -->
    <li class="col-sm-2">
      <ul>
        <li class="dropdown-header">Chart of Account</li>
        <li><a href="masterentry/accountgroup.php">Account Group</a></li>
        <li><a href="masterentry/accountsubgroup.php">Account Sub Group</a></li>
        <li><a href="/masterentry/accountaddgroup1">Account Add Group1</a></li>
        <li><a href="/masterentry/accountaddgroup2">Account Add Group2</a></li>
        <li><a href="masterentry/ledgers/ledger_list.php">General Ledger</a></li>
        <li><a href="/masterentry/subledger">Subledger</a></li>
        <li><a href="/generalledger/ledgerunitallocation">Ledger Unit Allocation</a></li>
        <li><a href="/generalledger/ledgermapping">Ledger Mapping</a></li>
        <li><a href="/FinanceEntry/LedgerOpening">Ledger Opening</a></li>
        <li><a href="/masterentry/budgetledger">Budget Ledger</a></li>
        <li><a href="/FinanceEntry/BillWiseOpening">Billwise Opening</a></li>
        <li><a href="/masterentry/mergeledger">Merge Ledger</a></li>
        <li><a href="/generalledger/ledgerschememapping">Ledger Scheme Mapping</a></li>
        <li><a href="/generalledger/userwiseledgerrights">Userwise Ledger Rights</a></li>
      </ul>
    </li>

    <!-- Product -->
    <li class="col-sm-2">
      <ul>
        <li class="dropdown-header">Product</li>
        <li><a href="/itemproduct">Item Product</a></li>
        <li><a href="/masterentry/productgroup">Group</a></li>
        <li><a href="/masterentry/productgroupone">Group 1</a></li>
        <li><a href="/masterentry/productgrouptwo">Group 2</a></li>
        <li><a href="/masterentry/productsubgroup">Sub Group</a></li>
        <li><a href="/masterentry/productunit">Unit</a></li>
        <li><a href="/masterentry/Brand">Brand</a></li>
        <li><a href="/masterentry/LocationMaster">Location</a></li>
        <li><a href="/InventoryEntry/ProductOpening">Product Opening</a></li>
        <li><a href="/InventoryEntry/ProductOpeningExistingProduct">Product Opening (Existing product)</a></li>
        <li><a href="/masterentry/productmonthlyclosingrate">Product Monthly Closing Rate</a></li>
        <li><a href="/masterentry/ProductScheme">Product Scheme</a></li>
        <li><a href="/valueAddedList">Value Added List</a></li>
        <li><a href="/masterentry/ProductComposition">Product Composition</a></li>
      </ul>
    </li>

    <!-- Billing Term, Area, Division -->
    <li class="col-sm-2">
      <ul>
        <li class="dropdown-header">Billing Term</li>
        <li><a href="/masterentry/purchasebillingterm">Purchase Term</a></li>
        <li><a href="/masterEntry/salesbillingterm">Sales Term</a></li>
        <li class="dropdown-header">Area/Agent</li>
        <li><a href="/masterentry/region">Region</a></li>
        <li><a href="/masterentry/mainarea">Main Area</a></li>
        <li class="dropdown-header">Division</li>
        <li><a href="/masterentry/divisiontype">Type</a></li>
        <li><a href="/masterentry/divisionmaster?MenuType=Division">Master</a></li>
      </ul>
    </li>

    <!-- Others -->
    <li class="col-sm-2">
      <ul>
        <li class="dropdown-header">Others</li>
        <li><a href="/masterentry/godown">Godown</a></li>
        <li><a href="/masterentry/costcenter">Cost Center</a></li>
        <li><a href="/masterentry/currency">Currency</a></li>
        <li><a href="/ListReport/ListingGeneralLedger">Master Listing</a></li>
      </ul>
    </li>

  </div>
</div>

<script>
  // Close popup on close button click
  document.getElementById('closePopup').addEventListener('click', () => {
    document.getElementById('masterPopup').style.display = 'none';
    document.body.style.overflow = ''; // allow scrolling again
  });

  // Close popup on clicking outside container
  document.getElementById('masterPopup').addEventListener('click', (e) => {
    if(e.target === e.currentTarget) {
      e.currentTarget.style.display = 'none';
      document.body.style.overflow = '';
    }
  });
</script>

</body>
</html>
