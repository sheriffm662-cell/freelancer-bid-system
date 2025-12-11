<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: client_login.php");
    exit();
}
include 'config.php';

$client_id = $_SESSION['client_id'];

$projects = $conn->query("
    SELECT * FROM projects
    WHERE client_id = $client_id
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>My Projects</h2>
    <a href="client_dashboard.php" class="btn btn-secondary btn-sm mb-3">Back</a>
    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <th>Budget (₹)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($p = $projects->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $p['title']; ?></td>
            <td><?php echo $p['budget']; ?></td>
            <td><?php echo $p['status']; ?></td>
            <td>
                <a href="client_view_bids.php?project_id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm">
                    View Bids
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
