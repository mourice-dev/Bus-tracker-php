<?php
require_once 'db.php';
require_once 'admin_header.php';

$message = '';
$error = '';

// Handle Add Schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $bus_id = $_POST['bus_id'];
    $route_id = $_POST['route_id'];
    $dept = $_POST['departure'];
    $arr = $_POST['arrival'];
    $price = $_POST['price'];

    try {
        $stmt = $pdo->prepare("INSERT INTO schedules (bus_id, route_id, departure_time, arrival_time, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$bus_id, $route_id, $dept, $arr, $price]);
        $message = "Trip scheduled successfully!";
    } catch (PDOException $e) {
        $error = "Error scheduling trip: " . $e->getMessage();
    }
}

// Handle Status Update
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    $pdo->prepare("UPDATE schedules SET status = 'cancelled' WHERE id = ?")->execute([$id]);
    $message = "Trip cancelled.";
}

$buses = $pdo->query("SELECT * FROM buses ORDER BY bus_name")->fetchAll();
$routes = $pdo->query("
    SELECT r.*, l1.name as start_name, l2.name as end_name 
    FROM routes r 
    JOIN locations l1 ON r.start_location_id = l1.id 
    JOIN locations l2 ON r.end_location_id = l2.id
")->fetchAll();

$schedules = $pdo->query("
    SELECT s.*, b.bus_name, b.bus_number, 
           l1.name as start_name, l2.name as end_name
    FROM schedules s
    JOIN buses b ON s.bus_id = b.id
    JOIN routes r ON s.route_id = r.id
    JOIN locations l1 ON r.start_location_id = l1.id
    JOIN locations l2 ON r.end_location_id = l2.id
    ORDER BY s.departure_time DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h1>Manage Schedules</h1>
    
    <?php if($message): ?>
        <div style="margin: 10px 0; padding: 10px; background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border-radius: 8px;"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Add Schedule Form -->
    <div class="glass mt-4" style="padding: 20px;">
        <h3 class="mb-2">Schedule a New Trip</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <input type="hidden" name="action" value="add">
            
            <div>
                <label class="text-muted">Select Route</label>
                <select name="route_id" required>
                    <option value="">Choose Route</option>
                    <?php foreach($routes as $r): ?>
                        <option value="<?php echo $r['id']; ?>">
                            <?php echo $r['start_name'] . ' -> ' . $r['end_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="text-muted">Select Bus</label>
                <select name="bus_id" required>
                    <option value="">Choose Bus</option>
                    <?php foreach($buses as $b): ?>
                        <option value="<?php echo $b['id']; ?>">
                            <?php echo $b['bus_name'] . ' (' . $b['bus_number'] . ')'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="text-muted">Departure</label>
                <input type="datetime-local" name="departure" required>
            </div>

            <div>
                <label class="text-muted">Arrival</label>
                <input type="datetime-local" name="arrival" required>
            </div>

            <div>
                <label class="text-muted">Price</label>
                <input type="number" name="price" required step="0.01" placeholder="0.00">
            </div>

            <div style="grid-column: 1 / -1;">
                <button type="submit" class="btn btn-primary">Schedule Trip</button>
            </div>
        </form>
    </div>

    <!-- Schedule List -->
    <div class="glass mt-4" style="padding: 20px; overflow-x: auto;">
        <h3 class="mb-2">Trip Schedules</h3>
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead style="border-bottom: 2px solid var(--border);">
                <tr style="text-align: left;">
                    <th style="padding: 10px;">Date/Time</th>
                    <th style="padding: 10px;">Route</th>
                    <th style="padding: 10px;">Bus</th>
                    <th style="padding: 10px;">Price</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($schedules as $s): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 10px;">
                        <div style="font-weight: bold;"><?php echo date('d M Y', strtotime($s['departure_time'])); ?></div>
                        <div class="text-muted" style="font-size: 0.9em;">
                            <?php echo date('H:i', strtotime($s['departure_time'])); ?> - 
                            <?php echo date('H:i', strtotime($s['arrival_time'])); ?>
                        </div>
                    </td>
                    <td style="padding: 10px;">
                        <?php echo htmlspecialchars($s['start_name']); ?> <br>
                        <i class="fas fa-arrow-down" style="color: var(--text-muted);"></i><br>
                        <?php echo htmlspecialchars($s['end_name']); ?>
                    </td>
                    <td style="padding: 10px;">
                        <?php echo htmlspecialchars($s['bus_name']); ?><br>
                        <span class="text-muted" style="font-size: 0.8em;"><?php echo htmlspecialchars($s['bus_number']); ?></span>
                    </td>
                    <td style="padding: 10px;">$<?php echo constant('number_format')($s['price'], 2); ?></td>
                    <td style="padding: 10px;">
                        <?php 
                        $statusColor = $s['status'] == 'scheduled' ? '#10b981' : '#ef4444';
                        echo "<span style='color: $statusColor;'>".ucfirst($s['status'])."</span>"; 
                        ?>
                    </td>
                    <td style="padding: 10px;">
                        <?php if($s['status'] == 'scheduled'): ?>
                            <a href="?cancel=<?php echo $s['id']; ?>" onclick="return confirm('Cancel this trip?')" style="color: #ef4444;">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
