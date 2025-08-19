<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inventory Mega Dropdown Centered Popup</title>
  <style>
    /* Reset and base */
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0; padding: 0;
      background: #f0f2f5;
      color: #333;
      overflow: hidden; /* prevent background scroll when popup is open */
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
      background: #222831;
      color: #eeeeee;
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

    /* Scrollbar for WebKit */
    .popup-container::-webkit-scrollbar {
      width: 8px;
    }
    .popup-container::-webkit-scrollbar-thumb {
      background: #c1a763;
      border-radius: 4px;
    }
    .popup-container::-webkit-scrollbar-track {
      background: #1a1a1a;
    }

    /* Close button top-right */
    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: transparent;
      border: none;
      font-size: 28px;
      color: #c1a763;
      cursor: pointer;
      transition: color 0.2s ease;
    }
    .close-btn:hover {
      color: #ffd54f;
    }

    /* Each column */
    .popup-container > ul {
      list-style: none;
      margin: 0;
      padding: 0;
      flex: 1 1 200px;
      min-width: 220px;
      border-right: 1px solid #444;
      display: flex;
      flex-direction: column;
    }
    /* Remove border on last */
    .popup-container > ul:last-child {
      border-right: none;
    }

    /* Dropdown header */
    .dropdown-header {
      font-weight: 700;
      font-size: 1.15rem;
      color: #c1a763;
      margin-bottom: 18px;
      padding-bottom: 6px;
      border-bottom: 2px solid #444;
      user-select: none;
    }

    /* Links */
    .popup-container li a {
      color: #dddcdc;
      padding: 7px 0;
      text-decoration: none;
      font-weight: 500;
      border-radius: 4px;
      transition: background-color 0.25s ease, color 0.25s ease, padding-left 0.25s ease;
      display: block;
    }
    .popup-container li a:hover {
      background-color: #c1a763;
      color: #222831;
      padding-left: 12px;
      font-weight: 600;
      box-shadow: 2px 2px 8px rgba(193,167,99,0.6);
    }

    /* Responsive */
    @media (max-width: 900px) {
      .popup-container {
        flex-direction: column;
        max-height: 90vh;
        padding: 20px;
      }
      .popup-container > ul {
        border-right: none;
        min-width: auto;
        margin-bottom: 25px;
      }
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
  </style>
</head>
<body>

<div class="overlay" id="megaPopup">
  <div class="popup-container" role="dialog" aria-modal="true" aria-labelledby="popupTitle">
    <button class="close-btn" aria-label="Close popup" id="closePopup">&times;</button>

    <ul>
      <li class="dropdown-header" id="popupTitle">Stock Transaction</li>
      <li><a href="/InventoryEntry/StockAdjustment">Stock Adjustment</a></li>
      <li><a href="/InventoryEntry/StockTransfer">Transfer</a></li>
      <li><a href="/InventoryEntry/FisicalStock">Physical Stock</a></li>
      <li><a href="/InventoryEntry/StockExpBrk">Exp/Brk</a></li>

      <li class="dropdown-header">Inventory Issue</li>
      <li><a href="/InventoryEntry/InventoryBillOfMaterial">Bill Of Material</a></li>
      <li><a href="/InventoryEntry/MaterialIssueIndent">Material Issue Indent</a></li>
      <li><a href="/InventoryEntry/InventoryIssue">Issue</a></li>
      <li><a href="/InventoryEntry/InventoryReturn">Return</a></li>

      <li class="dropdown-header">Finished Goods</li>
      <li><a href="/InventoryEntry/FinishedGoodsReceive">Receive</a></li>
      <li><a href="/InventoryEntry/FinishedGoodsReturn">Return</a></li>
      <li><a href="/InventoryEntry/FinishedGoodsProduction">Production</a></li>
      <li><a href="/InventoryEntry/ProductionValueUpdate">Production Value Update</a></li>
      <li><a href="/InventoryEntry/ProductionBOM">Production BOM</a></li>
      <li><a href="/InventoryEntry/Production">Production</a></li>
      <li><a href="/InventoryEntry/SuperStoreInventoryIssue">SuperStore Issue</a></li>
      <li><a href="/InventoryEntry/SuperStoreFinishedGoodsBOM">SuperStore BoM</a></li>
      <li><a href="/InventoryEntry/SuperstoreInventoryIssueFGI">SuperStore FG Receive</a></li>
      <li><a href="/InventoryEntry/MaterialIssueReturn">Issue/Return</a></li>

      <li class="dropdown-header">Production</li>
      <li><a href="/InventoryEntry/ProductionStage">Production Stage</a></li>
      <li><a href="/InventoryEntry/StagewiseProductionBOM">Production BOM</a></li>
      <li><a href="/InventoryEntry/StagewiseProduction">Production</a></li>
    </ul>

    <ul>
      <li class="dropdown-header">Register Report</li>
      <li><a href="/RptStockAnalysis/PhysicalStockShowData">Physical Stock Register</a></li>
      <li><a href="/RptStockAnalysis/ProductionShowData">Production Register</a></li>
      <li><a href="/InventoryEntry/UserwiseissueReturnReport">Issue Return Report</a></li>
      <li><a href="/InventoryEntry/UserWisWagesReport">Wages Report</a></li>
    </ul>

    <ul>
      <li class="dropdown-header">Stock In Out</li>
      <li><a href="/RptStockLedger/Index">Stock Ledger</a></li>
      <li><a href="/RptStockLedger/FrmStockLedgerBatchwise">Ledger Batchwise</a></li>
      <li><a href="/RptStockValuation/Index">Stock Valuation</a></li>
      <li><a href="/RptStockAnalysis/Index">Stock Analysis</a></li>
      <li><a href="/RptStockAnalysis/FrmGodownStock">Godown Stock</a></li>
      <li><a href="/RptStockAnalysis/FrmStockStatus">Stock Status</a></li>
      <li><a href="/RptStockAnalysis/FrmPriceHistory">Price History</a></li>
      <li><a href="/RptStockValuation/FrmStockAgeing">Stock Ageing</a></li>
      <li><a href="/RptStockLedger/FrmStockConsolidateExpBrk">Exp/Brk Consolidated</a></li>
      <li><a href="/RptStockValuation/FrmBranchStock">Branchwise Stock</a></li>
      <li><a href="/RptStockValuation/ReorderLevel">Reorder List</a></li>
    </ul>

    <ul>
      <li class="dropdown-header">Printing</li>
      <li><a href="#">Stock Adjustment</a></li>
      <li><a href="/DocPrinting/Index?Module=StockTransfer">Transfer</a></li>
      <li><a href="/DocPrinting/Index?Module=StockExpBrk">Exp/Brk</a></li>
      <li><a href="/DocPrinting/Index?Module=InventoryIssue">Inventory Issue</a></li>
      <li><a href="/DocPrinting/Index?Module=InventoryReturn">Inventory Return</a></li>
      <li><a href="/DocPrinting/Index?Module=FinishedGoodsReceive">FG Receive</a></li>
      <li><a href="/DocPrinting/Index?Module=FinishedGoodsReturn">FG Return</a></li>
      <ul>
         <li class="dropdown-header">Setting</li>
      <li><a href="/Utility/SystemSetting">System Setting</a></li>
      <li><a href="/Global/ControlValidation">Control Validation</a></li>
      <li><a href="/global/documentnumbering">Document Numbering</a></li>
      <li><a href="/PrintSetting/Index?Module=Inventroy">Print Setting</a></li>
      </ul>
    </ul>
  </div>
</div>

<script>
  // Close popup when close button clicked
  document.getElementById('closePopup').addEventListener('click', () => {
    document.getElementById('megaPopup').style.display = 'none';
    document.body.style.overflow = ''; // enable background scroll
  });

  // Optional: close popup on clicking outside the container
  document.getElementById('megaPopup').addEventListener('click', (e) => {
    if(e.target === e.currentTarget) {
      e.currentTarget.style.display = 'none';
      document.body.style.overflow = '';
    }
  });
</script>

</body>
</html>
