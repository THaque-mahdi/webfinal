<?php
require_once 'config.php';
require_once 'auth.php';

if (!isLoggedIn()) {
    header("Location: login.html");
    exit;
}

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Roaming Routes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Roaming Routes</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link">Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                <a href="logout.php" class="nav-link nav-login">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h3>Welcome to Your Dashboard!</h3>
                        <div class="mt-4">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?: 'Not provided'); ?></p>
                            <p><strong>Member since:</strong> <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        <a href="index.php" class="btn btn-primary mt-3">Start Exploring</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>