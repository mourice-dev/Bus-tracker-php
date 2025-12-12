<?php
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'passenger')");
            if ($stmt->execute([$name, $email, $hashed_password, $phone])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bus Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="justify-content: center; align-items: center; padding: 20px 0;">

    <div class="glass" style="padding: 40px; width: 100%; max-width: 450px;">
        <h2 class="text-center mb-4">Create Account</h2>
        
        <?php if($error): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: #fca5a5; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.5); color: #6ee7b7; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $success; ?> <a href="login.php">Login here</a>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-2">
                <label class="text-muted" style="display:block; margin-bottom:5px;">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe">
            </div>

            <div class="mb-2">
                <label class="text-muted" style="display:block; margin-bottom:5px;">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com">
            </div>

            <div class="mb-2">
                <label class="text-muted" style="display:block; margin-bottom:5px;">Phone Number (Optional)</label>
                <input type="text" name="phone" placeholder="+1234567890">
            </div>
            
            <div class="mb-2">
                <label class="text-muted" style="display:block; margin-bottom:5px;">Password</label>
                <input type="password" name="password" required placeholder="******">
            </div>

            <div class="mb-4">
                <label class="text-muted" style="display:block; margin-bottom:5px;">Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="******">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        
        <p class="text-center mt-4 text-muted">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>

</body>
</html>
