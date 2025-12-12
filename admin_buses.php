<?php
require_once 'db.php';
require_once 'admin_header.php';

$message = '';
$error = '';

// Handle Add Bus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $bus_name = trim($_POST['bus_name']);
    $bus_number = trim($_POST['bus_number']);
    $bus_type = $_POST['bus_type'];
    $capacity = (int)$_POST['capacity'];

    try {
        $stmt = $pdo->prepare("INSERT INTO buses (bus_name, bus_number, bus_type, capacity) VALUES (?, ?, ?, ?)");
        $stmt->execute([$bus_name, $bus_number, $bus_type, $capacity]);
        $message = "Bus added successfully!";
    } catch (PDOException $e) {
        $error = "Error adding bus: " . $e->getMessage();
    }
}

// Handle Delete Bus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM buses WHERE id = ?")->execute([$id]);
        $message = "Bus deleted successfully!";
    } catch (PDOException $e) {
        $error = "Cannot delete bus. It may be assigned to a schedule.";
    }
}

// Fetch Buses
$buses = $pdo->query("SELECT * FROM buses ORDER BY id DESC")->fetchAll();
?>

<div class="container mt-4">
    <h1>Manage Buses</h1>

    <?php if($message): ?>
        <div style="margin: 10px 0; padding: 10px; background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border-radius: 8px;"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div style="margin: 10px 0; padding: 10px; background: rgba(239, 68, 68, 0.2); color: #fca5a5; border-radius: 8px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Add Bus Form -->
    <div class="glass mt-4 p-4" style="padding: 20px;">
        <h3 class="mb-2">Add New Bus</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="text-muted">Bus Name</label>
                <input type="text" name="bus_name" required placeholder="e.g. Green Express">
            </div>
            <div>
                <label class="text-muted">Bus Number</label>
                <input type="text" name="bus_number" required placeholder="e.g. KA-01-AB-1234">
            </div>
            <div>
                <label class="text-muted">Type</label>
                <select name="bus_type">
                    <option value="AC">AC</option>
                    <option value="Non-AC">Non-AC</option>
                    <option value="Sleeper">Sleeper</option>
                    <option value="Volvo">Volvo</option>
                </select>
            </div>
            <div>
                <label class="text-muted">Capacity</label>
                <input type="number" name="capacity" required value="40">
            </div>
            <button type="submit" class="btn btn-primary">Add Bus</button>
        </form>
    </div>

    <!-- Bus List -->
    <div class="glass mt-4" style="padding: 20px; overflow-x: auto;">
        <h3 class="mb-2">Bus Fleet</h3>
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
            <thead style="border-bottom: 2px solid var(--border);">
                <tr style="text-align: left;">
                    <th style="padding: 10px;">ID</th>
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Number</th>
                    <th style="padding: 10px;">Type</th>
                    <th style="padding: 10px;">Capacity</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($buses as $bus): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 10px;"><?php echo $bus['id']; ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($bus['bus_type']); ?></td>
                    <td style="padding: 10px;"><?php echo $bus['capacity']; ?></td>
                    <td style="padding: 10px;">
                        <a href="?delete=<?php echo $bus['id']; ?>" onclick="return confirm('Are you sure?')" style="color: #ef4444;"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
