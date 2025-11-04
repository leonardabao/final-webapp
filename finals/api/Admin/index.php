<?php 
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carzone_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE userId = ?");
    $stmt->execute([$deleteId]);
    $_SESSION['message'] = "User record deleted successfully!";
    header("Location: index.php");
    exit();
}

// Get user statistics
$sellerCount = $conn->query("SELECT COUNT(*) FROM users WHERE role='seller'")->fetchColumn();
$buyerCount = $conn->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$inactiveCount = $conn->query("SELECT COUNT(*) FROM users WHERE status='inactive'")->fetchColumn();

// Most active month (total cars posted per month)
$activityStmt = $conn->query("
    SELECT DATE_FORMAT(datePosted, '%Y-%m') AS month, COUNT(*) AS total
    FROM car
    GROUP BY month
    ORDER BY month ASC
");

$months = [];
$totals = [];
while ($row = $activityStmt->fetch(PDO::FETCH_ASSOC)) {
    $months[] = $row['month'];
    $totals[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>

<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.sidebar { height: 100vh; background: linear-gradient(180deg, #4e73df 0%, #224abe 100%); color: #fff; padding: 1.5rem 1rem; position: sticky; top: 0; }
.sidebar h4 { font-weight: 600; letter-spacing: 0.5px; text-align: center; margin-bottom: 2rem; }
.sidebar a { color: #fff; text-decoration: none; display: block; padding: 10px 15px; margin: 8px 0; border-radius: 8px; transition: 0.3s; font-size: 15px; }
.sidebar a:hover, .sidebar a.active { background-color: #2e59d9; transform: translateX(4px); }
.card { border: none; border-radius: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-header { border-top-left-radius: 1rem; border-top-right-radius: 1rem; font-weight: 600; }
h2 { font-weight: 700; color: #4e73df; }
table th { background-color: #4e73df; color: white; text-align: center; vertical-align: middle; }
table td { text-align: center; vertical-align: middle; }
.alert-primary { background-color: #eaf1ff; color: #23408e; border: none; font-weight: 500; }
</style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <h4><i class="fa-solid fa-user-shield"></i> Admin Panel</h4>
      <a href="../Admin/index.php" class="active"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
      <a href="../../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-chart-line me-2"></i> Dashboard Overview</h2>
      </div>

      <!-- Alert Message -->
      <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fa-solid fa-check-circle me-2"></i><?= $_SESSION['message']; unset($_SESSION['message']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Charts Row -->
      <div class="row">
        <!-- User Statistics Chart -->
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header bg-primary text-white">
              <i class="fa-solid fa-chart-pie me-2"></i> User Statistics
            </div>
            <div class="card-body">
              <canvas id="userChart" height="150"></canvas>
            </div>
          </div>
        </div>

        <!-- Most Active Month Horizontal Bar Chart -->
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header bg-success text-white">
              <i class="fa-solid fa-chart-bar me-2"></i> Most Active Month
            </div>
            <div class="card-body">
              <canvas id="activeMonthChart" height="150"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="alert alert-primary">
        <i class="fa-solid fa-circle-info me-2"></i> Welcome Admin! Manage users from the table below.
      </div>

      <!-- Users Table -->
      <div class="card mt-4">
        <div class="card-header bg-primary text-white">
          <i class="fa-solid fa-users me-2"></i> Registered Users
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead>
              <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $stmt = $conn->query("SELECT * FROM users ORDER BY userId ASC");
              while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
              ?>
                <tr>
                  <td><?= $row['userId']; ?></td>
                  <td><?= htmlspecialchars($row['firstName']); ?></td>
                  <td><?= htmlspecialchars($row['middleName']); ?></td>
                  <td><?= htmlspecialchars($row['lastName']); ?></td>
                  <td><?= htmlspecialchars($row['email']); ?></td>
                  <td><?= htmlspecialchars($row['contactNumber']); ?></td>
                  <td><?= htmlspecialchars($row['address']); ?></td>
                  <td><span class="badge bg-info text-dark"><?= ucfirst($row['role']); ?></span></td>
                  <td>
                    <?php if ($row['status'] == 'inactive'): ?>
                      <span class="badge bg-danger">Inactive</span>
                    <?php else: ?>
                      <span class="badge bg-success">Active</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="index.php?delete_id=<?= $row['userId']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this record?');">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script>
const ctx = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Sellers', 'Buyers', 'Inactive Users'],
        datasets: [{
            label: 'Number of Users',
            data: [<?= $sellerCount ?>, <?= $buyerCount ?>, <?= $inactiveCount ?>],
            backgroundColor: ['#4e73df', '#1cc88a', '#e74a3b'],
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: { display: true, text: 'User Statistics Overview', font: { size: 16, weight: 'bold' } }
        },
        scales: { y: { beginAtZero: true, precision: 0 } }
    }
});

// Most Active Month Horizontal Bar Chart
const activeMonthCtx = document.getElementById('activeMonthChart').getContext('2d');
const months = <?= json_encode($months); ?>;
const totals = <?= json_encode($totals); ?>;

const maxTotal = Math.max(...totals);
const barColors = totals.map(v => v === maxTotal ? '#44fded' : '#4e73df');

const activeMonthChart = new Chart(activeMonthCtx, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Cars Posted',
            data: totals,
            backgroundColor: barColors,
            borderRadius: 10
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: 10 },
        plugins: {
            legend: { display: false },
            title: { display: true, text: 'Most Active Month', font: { size: 16, weight: 'bold' } },
            datalabels: { color: 'black', anchor: 'end', align: 'end', font: { weight: 'bold', size: 12 } }
        },
        scales: {
            x: { beginAtZero: true, precision: 0, ticks: { stepSize: 1 } },
            y: { ticks: { autoSkip: false, maxRotation: 0, minRotation: 0 } }
        }
    },
    plugins: [ChartDataLabels]
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
