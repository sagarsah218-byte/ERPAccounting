<?php include('../../php/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="wrapper">
  <aside class="sidebar">
    <h2>ERP Admin</h2>
    <nav>
     
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="/erp_mysql_complete_structure/companies_list.php">🏢 Company list</a>
      <a href="users.php">👥 Users</a>
      <a href="#">⚙️ Settings</a>
    </nav>
  </aside>

  <div class="main-content">
    <header class="topbar">
      <h1>Dashboard Overview</h1>
    </header>

    <section class="cards">
      <div class="card">
        <h3>Total Companies</h3>
        <p><?php echo $conn->query("SELECT COUNT(*) FROM companies")->fetch_row()[0]; ?></p>
      </div>
      <div class="card">
        <h3>Total Users</h3>
        <p><?php echo $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0]; ?></p>
      </div>
      <div class="card">
        <h3>Sales</h3>
        <p>$15,200</p>
      </div>
      <div class="card">
        <h3>Profit</h3>
        <p>$5,800</p>
      </div>
    </section>

    <section class="chart-section">
      <h3>System Overview</h3>
      <canvas id="overviewChart"></canvas>
    </section>
  </div>
</div>

<script>
  const ctx = document.getElementById('overviewChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Users', 'Companies'],
      datasets: [{
        label: 'Count',
        data: [<?php echo $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0]; ?>, <?php echo $conn->query("SELECT COUNT(*) FROM companies")->fetch_row()[0]; ?>],
        backgroundColor: ['#3498db', '#2ecc71']
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>
</body>
</html>