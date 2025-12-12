<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch Bookings
$bookings = $pdo->prepare("
    SELECT b.*, s.departure_time, s.arrival_time, 
           bus.bus_name, bus.bus_number,
           l1.name as start_name, l2.name as end_name
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN buses bus ON s.bus_id = bus.id
    JOIN routes r ON s.route_id = r.id
    JOIN locations l1 ON r.start_location_id = l1.id
    JOIN locations l2 ON r.end_location_id = l2.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$bookings->execute([$user_id]);
$myBookings = $bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Bus Tracker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">BusTracker</a>
            <div class="nav-links">
                <a href="index.php">Book New Ticket</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="height: 80px;"></div>

    <div class="container mt-4">
        <h1 class="mb-4">My Bookings</h1>

        <?php if(empty($myBookings)): ?>
            <div class="glass" style="padding: 40px; text-align: center;">
                <p class="text-muted">You haven't booked any trips yet.</p>
                <a href="index.php" class="btn btn-primary mt-2">Find a Bus</a>
            </div>
        <?php else: ?>
            <div style="display: grid; gap: 20px;">
                <?php foreach($myBookings as $b): ?>
                <div class="glass" style="padding: 20px; border-left: 4px solid var(--primary);">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h4><?php echo htmlspecialchars($b['start_name']); ?> <i class="fas fa-arrow-right"></i> <?php echo htmlspecialchars($b['end_name']); ?></h4>
                            <p class="text-muted mt-1">Bus: <?php echo htmlspecialchars($b['bus_name']); ?> (<?php echo htmlspecialchars($b['bus_number']); ?>)</p>
                            <p class="text-muted">Seat: <span style="color: var(--text-main); font-weight: bold;"><?php echo $b['seat_number']; ?></span></p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 1.2em; font-weight: bold;"><?php echo date('d M Y, H:i', strtotime($b['departure_time'])); ?></div>
                            <div class="mt-1">
                                <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 8px; border-radius: 4px; font-size: 0.9em;">
                                    <?php echo ucfirst($b['status']); ?>
                                </span>
                            </div>
                            <div class="mt-2" style="font-family: monospace; color: var(--text-muted);">PNR: <?php echo $b['pnr']; ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
