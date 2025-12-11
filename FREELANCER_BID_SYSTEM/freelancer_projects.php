<?php
session_start();
if (!isset($_SESSION['freelancer_id'])) {
    header("Location: freelancer_login.php");
    exit();
}
include 'config.php';

$result = $conn->query("
    SELECT projects.*, users.username AS client_name
    FROM projects
    JOIN users ON projects.client_id = users.id
    WHERE projects.status = 'open'
    ORDER BY projects.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Available Projects</h2>
    <a href="freelancer_dashboard.php" class="btn btn-secondary btn-sm mb-3">Back</a>
    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Client</th>
            <th>Budget (₹)</th>
            <th>Deadline</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['description']; ?></td> <!-- show description -->
            <td><?php echo $row['client_name']; ?></td>
            <td><?php echo $row['budget']; ?></td>
            <td><?php echo $row['deadline']; ?></td>
            <td>
                <a href="freelancer_bid.php?project_id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
                    Place Bid
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
