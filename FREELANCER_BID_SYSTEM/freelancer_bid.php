<?php
session_start();
if (!isset($_SESSION['freelancer_id'])) {
    header("Location: freelancer_login.php");
    exit();
}
include 'config.php';

$project_id     = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
$freelancer_id  = $_SESSION['freelancer_id'];
$message        = "";

$project = null;
if ($project_id > 0) {
    $res = $conn->query("SELECT * FROM projects WHERE id = $project_id");
    $project = $res->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bid_amount = $_POST['bid_amount'];
    $days       = $_POST['days'];

    $sql = "INSERT INTO bids (project_id, freelancer_id, bid_amount, days_to_complete)
            VALUES ($project_id, $freelancer_id, $bid_amount, $days)";
    if ($conn->query($sql) === TRUE) {
        $message = "Bid placed successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Bid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Place Bid</h3>
    <?php if ($project) { ?>
        <p><strong>Project:</strong> <?php echo $project['title']; ?></p>
        <p><strong>Budget:</strong> ₹<?php echo $project['budget']; ?></p>
    <?php } ?>
    <?php if ($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label>Your Bid Amount (₹)</label>
            <input type="number" step="0.01" name="bid_amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Days to Complete</label>
            <input type="number" name="days" class="form-control" required>
        </div>
        <button class="btn btn-success">Submit Bid</button>
        <a href="freelancer_projects.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
