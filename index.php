require_once 'db.php';
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Tracker - Premium Travel</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">BusTracker</a>
            <div class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary" style="padding: 8px 16px; margin-left: 10px;">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero" style="padding-top: 120px; padding-bottom: 60px; text-align: center;">
        <div class="container">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Travel in Style & Comfort</h1>
            <p class="text-muted" style="margin-bottom: 2rem; font-size: 1.1rem;">Track buses in real-time and book your seats instantly.</p>
            
            <!-- Search Widget -->
            <div class="glass" style="padding: 30px; max-width: 800px; margin: 0 auto;">
                <form action="search.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <label class="text-muted" style="display: block; text-align: left; margin-bottom: 5px; font-size: 0.9rem;">From</label>
                        <select name="source" required>
                            <option value="">Select Origin</option>
                            <!-- TODO: Populate from DB -->
                        </select>
                    </div>
                    <div>
                        <label class="text-muted" style="display: block; text-align: left; margin-bottom: 5px; font-size: 0.9rem;">To</label>
                        <select name="destination" required>
                            <option value="">Select Destination</option>
                            <!-- TODO: Populate from DB -->
                        </select>
                    </div>
                    <div>
                        <label class="text-muted" style="display: block; text-align: left; margin-bottom: 5px; font-size: 0.9rem;">Date</label>
                        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn btn-primary btn-block">Find Buses</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Services -->
    <div class="services section" style="padding: 40px 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div class="glass" style="padding: 20px; text-align: center;">
                    <i class="fas fa-bus" style="font-size: 2rem; color: var(--secondary); margin-bottom: 15px;"></i>
                    <h3>Live Tracking</h3>
                    <p class="text-muted mt-1">Know exactly where your bus is.</p>
                </div>
                <div class="glass" style="padding: 20px; text-align: center;">
                    <i class="fas fa-ticket-alt" style="font-size: 2rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h3>Easy Booking</h3>
                    <p class="text-muted mt-1">Book tickets in just a few taps.</p>
                </div>
                <div class="glass" style="padding: 20px; text-align: center;">
                    <i class="fas fa-couch" style="font-size: 2rem; color: #10b981; margin-bottom: 15px;"></i>
                    <h3>Premium Seats</h3>
                    <p class="text-muted mt-1">Choose your preferred seat comfortably.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
