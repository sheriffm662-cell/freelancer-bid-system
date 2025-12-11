<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: client_login.php");
    exit();
}
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $budget      = $_POST['budget'];
    $deadline    = $_POST['deadline'];
    $client_id   = $_SESSION['client_id'];

    $sql = "INSERT INTO projects (title, description, budget, deadline, client_id)
            VALUES ('$title', '$description', '$budget', '$deadline', '$client_id')";
    if ($conn->query($sql) === TRUE) {
        $message = "Project posted successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Post Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Post New Project</h3>
    <?php if ($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label>Budget (₹)</label>
            <input type="number" step="0.01" name="budget" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deadline</label>
            <input type="date" name="deadline" class="form-control">
        </div>
        <button class="btn btn-success">Post Project</button>
        <a href="client_dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
