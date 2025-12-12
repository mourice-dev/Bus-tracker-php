<?php
require_once 'db.php';
require_once 'admin_header.php';

// Fetch Quick Stats
$busCount = $pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn();
$routeCount = $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role='passenger'")->fetchColumn();
$todayBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE DATE(booking_date) = CURDATE()")->fetchColumn();
?>

<div class="container mt-4">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div class="glass" style="padding: 20px; border-left: 4px solid var(--primary);">
            <h3 class="text-muted">Total Buses</h3>
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $busCount; ?></div>
        </div>
        <div class="glass" style="padding: 20px; border-left: 4px solid var(--secondary);">
            <h3 class="text-muted">Routes</h3>
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $routeCount; ?></div>
        </div>
        <div class="glass" style="padding: 20px; border-left: 4px solid #10b981;">
            <h3 class="text-muted">Passengers</h3>
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $userCount; ?></div>
        </div>
        <div class="glass" style="padding: 20px; border-left: 4px solid #f59e0b;">
            <h3 class="text-muted">Today's Bookings</h3>
            <div style="font-size: 2rem; font-weight: bold;"><?php echo $todayBookings; ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <h2 class="mt-4 mb-2">Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="admin_buses.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Bus</a>
        <a href="admin_routes.php" class="btn btn-primary"><i class="fas fa-route"></i> Add Route</a>
        <a href="admin_schedules.php" class="btn btn-primary"><i class="fas fa-clock"></i> Schedule Trip</a>
    </div>

</div>

</body>
</html>
