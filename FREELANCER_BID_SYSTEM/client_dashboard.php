<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: client_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Client Dashboard</h2>
    <p>Welcome, you are logged in as a client.</p>
    
</div>
</body>
</html>

<div class="mt-4">
    <a href="client_post_project.php" class="btn btn-primary btn-sm me-2">Post New Project</a>
    <a href="client_projects.php" class="btn btn-info btn-sm me-2">My Projects</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>


