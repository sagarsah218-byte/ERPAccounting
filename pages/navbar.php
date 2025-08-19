<?php
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$unit = isset($_SESSION['unit']) ? $_SESSION['unit'] : 'No Unit';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Double Navbar with Working Dropdowns</title>
  <style>
body {
      margin: 0;
      font-family: Arial, sans-serif;
      font-family: Arial, sans-serif;
      background-color: #1a252f; /* Background outside the dropdown */
    }

    /* Topbar */
    .topbar {
      background-color: #34495e;
      color: #ecf0f1;
      padding: 5px 20px;
      font-size: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar .brand {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: bold;
      font-size: 20px;
    }

    .topbar .brand img {
      width: 28px;
      height: 28px;
    }

    .topbar .user-info {
      display: flex;
      gap: 25px;
      align-items: center;
    }

    /* Navbar */
    .navbar {
      background-color: #2c3e50;
      display: flex;
      align-items: center;
      padding: 12px 20px;
      color: white;
      gap: 20px;
    }

    .navbar .menu-container {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .navbar .menu a,
    .dropdown-wrapper .user-text,
    .mega-wrapper .user-text {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 5px 5px;
      border-radius: 4px;
      transition: background-color 0.3s ease;
      cursor: pointer;
    }

    .navbar .menu a:hover,
    .dropdown-wrapper:hover .user-text,
    .mega-wrapper:hover .user-text {
      background-color: #1abc9c;
    }

    /* Dropdown Common Wrappers */
    .dropdown-wrapper,
    .mega-wrapper {
      position: relative;
    }

    /* Home Dropdown */
    .dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background-color: #34495e;
      min-width: 140px;
      border-radius: 4px;
      margin-top: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      z-index: 1000;
    }

    .dropdown a {
      display: block;
      padding: 10px 15px;
      color: white;
      text-decoration: none;
    }

    .dropdown a:hover {
      background-color: #1abc9c;
    }

    .dropdown-wrapper:hover .dropdown {
      display: block;
    }

    /* Mega Dropdown */
    .mega-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      width: 800px;
      background-color: #34495e;
      color: white;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      border-bottom: 5px solid #c1a763;
      z-index: 1000;
      display: none;
      flex-wrap: wrap;
      gap: 30px;
    }

    .mega-wrapper:hover .mega-menu {
      display: flex;
    }

    .mega-menu-column {
      flex: 1 1 180px;
    }

    .mega-menu-column h4 {
      margin-top: 0;
      color: #f1c40f;
      font-size: 16px;
    }

    .mega-menu-column a {
      display: block;
      padding: 6px 0;
      color: white;
      text-decoration: none;
      font-size: 14px;
    }

    .mega-menu-column a:hover {
      color: #1abc9c;
    }
      .menu {
  position: relative;
  display: inline-block;
}

.dropbtn {
  background-color: #3498db;
  color: white;
  padding: 10px 20px;
  font-size: 16px;
  border: none;
  cursor: pointer;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 180px;
  box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {
  background-color: #f1f1f1;
}

.dropdown:hover .dropdown-content {
  display: block;
}

.dropdown:hover .dropbtn {
}
  </style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
  <div class="brand">
    <img src="../images/company-icon.png" alt="Company Icon" />
    ERP Management
  </div>
  <div class="user-info">
    <div>Logged in as: <strong><?= htmlspecialchars($username) ?></strong></div>
    <div>Unit: <strong><?= htmlspecialchars($unit) ?></strong></div>
  </div>
</div>

<!-- Navbar -->
<div class="navbar">
  <div class="menu-container">

    <!-- Home Dropdown -->
    <div class="dropdown-wrapper">
      <div class="user-text">Home ▼</div>
      <div class="dropdown">
        <a href="Dashboard/dashboard.php">Dashboard</a>
        <a href="../logout.php" onclick="return confirm('Are you sure you want to log out?')">Log Out</a>
      </div>
    </div>

    <!-- Master Dropdowns (all same dropdown content) -->
    <div class="mega-wrapper">
      <div class="user-text">Master ▼</div>
      <div class="mega-menu">
         <?php include __DIR__ . '/Master/master_dropdown.php'; ?>
      </div>
    </div>
    <div class="mega-wrapper">
      <div class="user-text">Finance ▼</div>
      <div class="mega-menu">
         <?php include __DIR__ . '/Finance/Finance_dropdwon.php'; ?>
      </div>
    </div>

    <div class="mega-wrapper">
      <div class="user-text">Sales ▼</div>
      <div class="mega-menu">
        <?php include __DIR__ . '/sales/sales_dropdqon.php'; ?>
      </div>
    </div>

    <div class="mega-wrapper">
      <div class="user-text">Purchase ▼</div>
      <div class="mega-menu">
        <?php include __DIR__.'/purchase/purchase_dropwon.php'; ?>
      </div>
    </div>

    <div class="mega-wrapper">
      <div class="user-text">Inventory ▼</div>
      <div class="mega-menu">
       <?php include __DIR__ . '/Inventory/Inventory_dropwon.php'; ?>
      </div>
    </div>

  <div class="dropdown-wrapper">
  <div class="user-text">Users ▼</div>
  <div class="dropdown">
    <a href="company_update.php">Company Update</a>
    <a href="user_group.php">User Group</a>
    <a href="company_right.php">Company Right</a>
    <a href="user_right.php">User Right</a>
  </div>
</div>


</body>
</html>
