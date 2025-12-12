<?php
require_once 'db.php';

$source_id = $_GET['source'] ?? '';
$dest_id = $_GET['destination'] ?? '';
$date = $_GET['date'] ?? date('Y-m-d');

// Validation / Fetching
$schedules = [];
if ($source_id && $dest_id) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, b.bus_name, b.bus_type, b.capacity,
                   r.distance_km, r.duration_approx,
                   l1.name as start_name, l2.name as end_name
            FROM schedules s
            JOIN routes r ON s.route_id = r.id
            JOIN buses b ON s.bus_id = b.id
            JOIN locations l1 ON r.start_location_id = l1.id
            JOIN locations l2 ON r.end_location_id = l2.id
            WHERE r.start_location_id = ? 
            AND r.end_location_id = ?
            AND DATE(s.departure_time) = ?
            AND s.status = 'scheduled'
            ORDER BY s.departure_time ASC
        ");
        $stmt->execute([$source_id, $dest_id, $date]);
        $schedules = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = "Error fetching buses.";
    }
} else {
    // If no search, maybe show all for today? Or just ask to search.
    // For now, let's just show a message.
}

// Fetch Locations for Search Bar (re-used)
$locations = $pdo->query("SELECT * FROM locations ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Bus Tracker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- Simple Nav -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">BusTracker</a>
            <div class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div style="height: 80px;"></div>

    <div class="container mt-4">
        
        <!-- Refine Search -->
        <div class="glass mb-4" style="padding: 20px;">
            <form action="search.php" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <select name="source" required style="flex: 1;">
                    <option value="">Origin</option>
                    <?php foreach($locations as $loc) echo "<option value='{$loc['id']}' ".($source_id==$loc['id']?'selected':'').">{$loc['name']}</option>"; ?>
                </select>
                <select name="destination" required style="flex: 1;">
                    <option value="">Destination</option>
                    <?php foreach($locations as $loc) echo "<option value='{$loc['id']}' ".($dest_id==$loc['id']?'selected':'').">{$loc['name']}</option>"; ?>
                </select>
                <input type="date" name="date" value="<?php echo $date; ?>" required style="flex: 1;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <!-- Results -->
        <h2 class="mb-2">Available Buses</h2>
        <?php if(empty($schedules)): ?>
            <div class="glass" style="padding: 30px; text-align: center;">
                <p class="text-muted">No buses found for this route on this date.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach($schedules as $s): ?>
                <div class="glass" style="padding: 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px;">
                    <div>
                        <h3 style="color: var(--primary);"><?php echo htmlspecialchars($s['bus_name']); ?></h3>
                        <p class="text-muted" style="font-size: 0.9em;"><?php echo htmlspecialchars($s['bus_type']); ?></p>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="font-size: 1.2em; font-weight: bold;"><?php echo date('H:i', strtotime($s['departure_time'])); ?></div>
                        <div class="text-muted" style="font-size: 0.8em;"><?php echo htmlspecialchars($s['start_name']); ?></div>
                    </div>

                    <div style="text-align: center; color: var(--text-muted);">
                        <i class="fas fa-arrow-right"></i>
                        <div style="font-size: 0.8em;"><?php echo $s['duration_approx']; ?></div>
                    </div>

                    <div style="text-align: center;">
                        <div style="font-size: 1.2em; font-weight: bold;"><?php echo date('H:i', strtotime($s['arrival_time'])); ?></div>
                        <div class="text-muted" style="font-size: 0.8em;"><?php echo htmlspecialchars($s['end_name']); ?></div>
                    </div>

                    <div style="text-align: right;">
                        <div style="font-size: 1.5em; font-weight: bold; color: #10b981;">$<?php echo number_format($s['price'], 2); ?></div>
                        <a href="booking.php?schedule_id=<?php echo $s['id']; ?>" class="btn btn-primary mt-1">Select Seats</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
