<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Bus Tracker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <nav class="navbar">
        <div class="container nav-content">
            <a href="admin_dashboard.php" class="logo">BusAdmin</a>
            <div class="nav-links">
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_buses.php">Buses</a>
                <a href="admin_routes.php">Routes</a>
                <a href="admin_schedules.php">Schedules</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div style="height: 80px;"></div> <!-- Spacer for fixed navbar -->
