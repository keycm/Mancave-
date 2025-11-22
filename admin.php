<?php
session_start();
include 'config.php';

// --- SESSION CHECK ---
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
// Redirect if not admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// --- DASHBOARD DATA ---
$stats = [
    'customer_month' => 0,
    'customer_today' => 0,
];

$query_bookings = "SELECT COUNT(*) AS total FROM bookings WHERE deleted_at IS NULL AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
$result_bookings = mysqli_query($conn, $query_bookings);
if ($result_bookings) {
    $stats['customer_month'] = mysqli_fetch_assoc($result_bookings)['total'];
}

$query_inquiries = "SELECT COUNT(*) AS total FROM inquiries WHERE status = 'unread'";
$result_inquiries = mysqli_query($conn, $query_inquiries);
if ($result_inquiries) {
    $stats['customer_today'] = mysqli_fetch_assoc($result_inquiries)['total'];
}

// --- RECENT BOOKINGS (for Dashboard table) ---
$recent_bookings = [];
$sql_recent = "SELECT * FROM bookings WHERE deleted_at IS NULL ORDER BY id DESC LIMIT 5";
$result_recent = mysqli_query($conn, $sql_recent);
if ($result_recent) {
    while ($row = mysqli_fetch_assoc($result_recent)) {
        $recent_bookings[] = $row;
    }
}

// --- CHART DATA (for Dashboard chart) ---
$selectedYear = date('Y');
$months = [];
$bookingsData = array_fill(0, 12, 0);

for ($m = 1; $m <= 12; $m++) {
    $months[] = date("M", mktime(0, 0, 0, $m, 1));
}

$query_chart = "SELECT MONTH(created_at) AS month, COUNT(*) AS total 
                FROM bookings 
                WHERE deleted_at IS NULL 
                AND YEAR(created_at) = $selectedYear 
                GROUP BY MONTH(created_at)";
$result_chart = mysqli_query($conn, $query_chart);
if ($result_chart) {
    while ($row = mysqli_fetch_assoc($result_chart)) {
        $bookingsData[$row['month'] - 1] = (int) $row['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanto Kartell - Admin Dashboard</title>
    
    <link rel="stylesheet" href="admin_new_style.css"> 
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-top-group">
            <div class="sidebar-logo">
                <img src="kanto.png" alt="Kanto Kartell Logo" class="logo-image">
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="admin.php" title="Dashboard"><i class="fas fa-th-large"></i></a></li>
                    <li>
                        <a href="reservations.php" title="Reservations"><i class="fas fa-calendar-alt"></i></a> </li>
                    <li>
                        <a href="content.php" title="Content"><i class="fas fa-image"></i></a> </li>
                    <li>
                        <a href="users.php" title="Users"><i class="fas fa-users"></i></a> </li>
                    <li>
                        <a href="super_admin.php" title="Super Admin"><i class="fas fa-user-cog"></i></a> </li>
                    
                    <li>
                        <a href="trash.php" title="Trash"><i class="fas fa-trash-alt"></i></a> </li>
                </ul>
            </nav>
        </div>

        <div class="sidebar-logout">
            <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a> 
        </div>
    </aside>

    <main class="main-content">
        
        <header class="main-header">
            <div class="header-left">
                <i id="header-icon" class="fas fa-th-large"></i>
                <i class="fas fa-play"></i>
                <h1 id="header-title">Dashboard</h1>
            </div>
            <div class="header-right">
                <i class="fas fa-info-circle"></i>
            </div>
        </header>

        <div class="cards-container" id="dashboard-section">
            <div class="card-row">
                <div class="card welcome-card">
                    <div class="welcome-text">
                        <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                        <p>It's nice to see you here...</p>
                    </div>
                    <div class="welcome-image">
                        <img src="Barber Icon Dashboard.png" alt="Barber Illustration">
                    </div>
                </div>

                <div class="stats-container">
                    <div class="card stat-card">
                        <span class="stat-number"><?php echo $stats['customer_month']; ?></span>
                        <span class="stat-change increase">+<?php echo $stats['customer_month']; ?></span>
                        <p class="stat-label">Bookings this month</p>
                    </div>
                    <div class="card stat-card">
                        <span class="stat-number"><?php echo $stats['customer_today']; ?></span>
                        <span class="stat-change decrease">-<?php echo $stats['customer_today']; ?></span>
                        <p class="stat-label">Pending Inquiries</p>
                    </div>
                </div>

                <div class="card top-haircuts-card">
                    <h3 class="chart-title">Top Haircuts</h3>
                    <div class="pie-chart-layout">
                        <div class="pie-chart">
                            <span class="pie-label" style="top: 25%; left: 25%; transform: translate(-50%, -50%);">43%</span>
                            <span class="pie-label" style="top: 70%; left: 30%; transform: translate(-50%, -50%);">25%</span>
                            <span class="pie-label" style="top: 75%; left: 65%; transform: translate(-50%, -50%);">15%</span>
                            <span class="pie-label" style="top: 55%; left: 80%; transform: translate(-50%, -50%);">10%</span>
                            <span class="pie-label" style="top: 25%; left: 80%; transform: translate(-50%, -50%); color: #555;">7%</span>
                        </div>
                        <ul class="pie-legend">
                            <li><span class="color-dot" style="background: #f39c12;"></span> Buzz Cut</li>
                            <li><span class="color-dot" style="background: #f9a825;"></span> Warrior Cut</li>
                            <li><span class="color-dot" style="background: #fbc02d;"></span> 8 Guard</li>
                            <li><span class="color-dot" style="background: #fce49c;"></span> Mullet Cut</li>
                            <li><span class="color-dot" style="background: #fff9c4; border: 1px solid #eee;"></span> Two Block</li>
                        </ul>
                    </div>
                </div>
            </div> 
            
            <div class="card-row">
                <div class="card recent-card">
                    <h3>Recent Bookings</h3>
                    <div class="recent-table-wrapper">
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Time</th>
                                    <th>Service Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_bookings)): ?>
                                    <tr>
                                        <td colspan="5">No recent bookings found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recent_bookings as $row): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['vehicle_type']); ?></td>
                                        <td><?php echo htmlspecialchars($row['service']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card chart-card">
                    <h3 class="chart-title">Monthly Bookings</h3> 
                    <div class="bar-chart-container">
                        <div class="y-axis"> 
                            </div>
                        <div class="bar-chart">
                            <canvas id="monthlyBookingsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div> 
        </div>

    </main>

<script>
    // --- Pass PHP Chart Data to JavaScript ---
    const chartLabels = <?php echo json_encode($months); ?>;
    const chartBookingsData = <?php echo json_encode($bookingsData); ?>;
</script>
<script src="admin_new_script.js"></script>

</body>
</html>