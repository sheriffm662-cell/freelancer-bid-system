<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: client_login.php");
    exit();
}
include 'config.php';

$project_id = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
$message = "";

// if client clicks Accept
if (isset($_GET['accept_bid'])) {
    $bid_id = (int)$_GET['accept_bid'];

    // mark accepted bid
    $conn->query("UPDATE bids SET status = 'accepted' WHERE id = $bid_id");
    // mark others as rejected
    $conn->query("UPDATE bids SET status = 'rejected' WHERE project_id = $project_id AND id <> $bid_id");
    // update project status
    $conn->query("UPDATE projects SET status = 'awarded' WHERE id = $project_id");

    $message = "Bid accepted and project awarded.";
}

// get project info
$project = null;
if ($project_id > 0) {
    $res = $conn->query("SELECT * FROM projects WHERE id = $project_id");
    $project = $res->fetch_assoc();
}

// get bids for this project
$bids = $conn->query("
    SELECT bids.*, users.username AS freelancer_name
    FROM bids
    JOIN users ON bids.freelancer_id = users.id
    WHERE bids.project_id = $project_id
    ORDER BY bids.bid_amount ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Project Bids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Project Bids</h3>
    <a href="client_projects.php" class="btn btn-secondary btn-sm mb-3">Back</a>

    <?php if ($project) { ?>
        <p><strong>Project:</strong> <?php echo $project['title']; ?></p>
        <p><strong>Status:</strong> <?php echo $project['status']; ?></p>
    <?php } ?>

    <?php if ($message) echo "<div class='alert alert-success'>$message</div>"; ?>

    <table class="table table-bordered">
        <tr>
            <th>Freelancer</th>
            <th>Bid Amount (₹)</th>
            <th>Days</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($b = $bids->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $b['freelancer_name']; ?></td>
            <td><?php echo $b['bid_amount']; ?></td>
            <td><?php echo $b['days_to_complete']; ?></td>
            <td><?php echo $b['status']; ?></td>
            <td>
                <?php if ($project['status'] == 'open' && $b['status'] == 'pending') { ?>
                    <a href="client_view_bids.php?project_id=<?php echo $project_id; ?>&accept_bid=<?php echo $b['id']; ?>" class="btn btn-success btn-sm">
                        Accept Bid
                    </a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
