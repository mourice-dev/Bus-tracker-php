<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$schedule_id = $_GET['schedule_id'] ?? 0;
$error = '';
$success = '';

// Fetch Schedule Details
$stmt = $pdo->prepare("
    SELECT s.*, b.capacity, st.name as start_name, en.name as end_name, b.bus_name
    FROM schedules s 
    JOIN buses b ON s.bus_id = b.id
    JOIN routes r ON s.route_id = r.id
    JOIN locations st ON r.start_location_id = st.id
    JOIN locations en ON r.end_location_id = en.id
    WHERE s.id = ?
");
$stmt->execute([$schedule_id]);
$schedule = $stmt->fetch();

if (!$schedule) {
    die("Invalid Schedule ID");
}

// Fetch Booked Seats
$bookedStmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE schedule_id = ? AND status = 'confirmed'");
$bookedStmt->execute([$schedule_id]);
$bookedSeats = $bookedStmt->fetchAll(PDO::FETCH_COLUMN);

// Handle Booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seats = $_POST['seats'] ?? [];
    if (empty($seats)) {
        $error = "Please select at least one seat.";
    } else {
        $pnr = 'PNR' . strtoupper(uniqid());
        $user_id = $_SESSION['user_id'];
        
        $pdo->beginTransaction();
        try {
            $insertStmt = $pdo->prepare("INSERT INTO bookings (user_id, schedule_id, seat_number, pnr) VALUES (?, ?, ?, ?)");
            foreach ($seats as $seat) {
                if (in_array($seat, $bookedSeats)) {
                    throw new Exception("Seat $seat is already booked.");
                }
                $insertStmt->execute([$user_id, $schedule_id, $seat, $pnr]);
            }
            $pdo->commit();
            header("Location: dashboard.php");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Booking failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seats - Bus Tracker</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .seat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            max-width: 300px;
            margin: 0 auto;
        }
        .seat-checkbox {
            display: none;
        }
        .seat-label {
            display: block;
            padding: 10px;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .seat-checkbox:checked + .seat-label {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        .seat-label.disabled {
            background: rgba(239, 68, 68, 0.2);
            color: rgba(255, 255, 255, 0.3);
            cursor: not-allowed;
            border-color: transparent;
        }
        /* Aisle gap */
        .seat-grid div:nth-child(4n-2) {
            margin-right: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">BusTracker</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
            </div>
        </div>
    </nav>
    <div style="height: 80px;"></div>

    <div class="container mt-4 mb-4">
        
        <div class="glass" style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <h2 class="text-center mb-2">Select Seats</h2>
            <p class="text-center text-muted mb-4">
                <?php echo $schedule['start_name']; ?> to <?php echo $schedule['end_name']; ?><br>
                <?php echo date('d M, H:i', strtotime($schedule['departure_time'])); ?>
            </p>

            <?php if($error): ?>
                <div style="background: rgba(239, 68, 68, 0.2); padding: 10px; border-radius: 8px; margin-bottom: 20px; color: #fca5a5; text-align: center;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="seat-grid">
                    <?php for($i = 1; $i <= $schedule['capacity']; $i++): ?>
                        <?php 
                        $isBooked = in_array($i, $bookedSeats);
                        $class = $isBooked ? 'disabled' : '';
                        ?>
                        <div style="<?php if($i % 2 == 0 && $i % 4 != 0) echo 'margin-right: 30px;'; ?>"> <!-- Manual Aisle margin logic -->
                            <?php if(!$isBooked): ?>
                                <input type="checkbox" name="seats[]" value="<?php echo $i; ?>" id="seat-<?php echo $i; ?>" class="seat-checkbox">
                                <label for="seat-<?php echo $i; ?>" class="seat-label"><?php echo $i; ?></label>
                            <?php else: ?>
                                <div class="seat-label disabled"><?php echo $i; ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="mt-4 pt-4" style="border-top: 1px solid var(--border);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div>
                            <span class="text-muted">Price per seat</span>
                            <div style="font-size: 1.2em; font-weight: bold;">$<?php echo number_format($schedule['price'], 2); ?></div>
                        </div>
                        <div class="text-muted" style="font-size: 0.9em;">
                            <span style="display: inline-block; width: 10px; height: 10px; background: var(--primary); border-radius: 2px;"></span> Selected
                            <span style="display: inline-block; width: 10px; height: 10px; background: rgba(239, 68, 68, 0.2); border-radius: 2px; margin-left: 10px;"></span> Booked
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Confirm Booking</button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
