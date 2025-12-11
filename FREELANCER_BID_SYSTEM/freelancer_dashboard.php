<?php
session_start();
if (!isset($_SESSION['freelancer_id'])) {
    header("Location: freelancer_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Freelancer Dashboard</h2>
    <p>Welcome, you are logged in as a freelancer.</p>
    <div class="mt-4">
    <a href="freelancer_projects.php" class="btn btn-primary btn-sm me-2">View Open Projects</a>
    <a href="freelancer_my_bids.php" class="btn btn-info btn-sm me-2">My Bids</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</div>
</div>
</body>
</html>
