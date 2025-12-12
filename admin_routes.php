<?php
require_once 'db.php';
require_once 'admin_header.php';

$message = '';
$error = '';

// Handle Add Location
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_location') {
        $name = trim($_POST['location_name']);
        if ($name) {
            try {
                $stmt = $pdo->prepare("INSERT INTO locations (name, city) VALUES (?, ?)");
                $stmt->execute([$name, $name]); // Using name as city for simplicity
                $message = "Location added!";
            } catch (PDOException $e) {
                $error = "Error adding location.";
            }
        }
    } elseif ($_POST['action'] === 'add_route') {
        $start = $_POST['start_id'];
        $end = $_POST['end_id'];
        $dist = $_POST['distance'];
        $dur = $_POST['duration'];

        if ($start === $end) {
            $error = "Start and destination cannot be the same.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO routes (start_location_id, end_location_id, distance_km, duration_approx) VALUES (?, ?, ?, ?)");
                $stmt->execute([$start, $end, $dist, $dur]);
                $message = "Route created successfully!";
            } catch (PDOException $e) {
                $error = "Error creating route.";
            }
        }
    }
}

// Handle Delete
if (isset($_GET['delete_route'])) {
    $id = (int)$_GET['delete_route'];
    try {
        $pdo->prepare("DELETE FROM routes WHERE id = ?")->execute([$id]);
        $message = "Route deleted.";
    } catch (PDOException $e) {
        $error = "Cannot delete route used in schedules.";
    }
}

$locations = $pdo->query("SELECT * FROM locations ORDER BY name")->fetchAll();
$routes = $pdo->query("
    SELECT r.*, l1.name as start_name, l2.name as end_name 
    FROM routes r 
    JOIN locations l1 ON r.start_location_id = l1.id 
    JOIN locations l2 ON r.end_location_id = l2.id 
    ORDER BY r.id DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h1>Manage Routes</h1>

    <?php if($message): ?>
        <div style="margin: 10px 0; padding: 10px; background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border-radius: 8px;"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div style="margin: 10px 0; padding: 10px; background: rgba(239, 68, 68, 0.2); color: #fca5a5; border-radius: 8px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        
        <!-- Add Location -->
        <div class="glass" style="padding: 20px;">
            <h3 class="mb-2">1. Add City/Location</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_location">
                <div class="mb-2">
                    <label class="text-muted">City Name</label>
                    <input type="text" name="location_name" required placeholder="e.g. New York">
                </div>
                <button type="submit" class="btn btn-primary">Add Location</button>
            </form>
        </div>

        <!-- Add Route -->
        <div class="glass" style="padding: 20px;">
            <h3 class="mb-2">2. Create Route</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_route">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <label class="text-muted">From</label>
                        <select name="start_id" required>
                            <option value="">Select</option>
                            <?php foreach($locations as $loc) echo "<option value='{$loc['id']}'>{$loc['name']}</option>"; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-muted">To</label>
                        <select name="end_id" required>
                            <option value="">Select</option>
                            <?php foreach($locations as $loc) echo "<option value='{$loc['id']}'>{$loc['name']}</option>"; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-2 mt-1">
                    <label class="text-muted">Distance</label>
                    <input type="text" name="distance" placeholder="e.g. 350 km">
                </div>
                <div class="mb-2">
                    <label class="text-muted">Duration</label>
                    <input type="text" name="duration" placeholder="e.g. 5h 30m">
                </div>
                <button type="submit" class="btn btn-primary">Create Route</button>
            </form>
        </div>
    </div>

    <!-- Routes List -->
    <div class="glass mt-4" style="padding: 20px; overflow-x: auto;">
        <h3 class="mb-2">Existing Routes</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="border-bottom: 2px solid var(--border);">
                <tr style="text-align: left;">
                    <th style="padding: 10px;">Route</th>
                    <th style="padding: 10px;">Distance</th>
                    <th style="padding: 10px;">Duration</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($routes as $r): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 10px;">
                        <?php echo htmlspecialchars($r['start_name']); ?> 
                        <i class="fas fa-arrow-right" style="margin: 0 5px; color: var(--text-muted);"></i> 
                        <?php echo htmlspecialchars($r['end_name']); ?>
                    </td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($r['distance_km']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($r['duration_approx']); ?></td>
                    <td style="padding: 10px;">
                        <a href="?delete_route=<?php echo $r['id']; ?>" onclick="return confirm('Delete this route?')" style="color: #ef4444;"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
