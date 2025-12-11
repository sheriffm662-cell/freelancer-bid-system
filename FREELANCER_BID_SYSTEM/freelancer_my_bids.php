<?php
session_start();
if (!isset($_SESSION['freelancer_id'])) {
    header("Location: freelancer_login.php");
    exit();
}
include 'config.php';
include 'header.php';

$freelancer_id = $_SESSION['freelancer_id'];

$bids = $conn->query("
    SELECT bids.*, projects.title AS project_title
    FROM bids
    JOIN projects ON bids.project_id = projects.id
    WHERE bids.freelancer_id = $freelancer_id
    ORDER BY bids.created_at DESC
");
?>
<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card card-shadow">
      <div class="card-body">
        <h3 class="mb-3">My Bids</h3>
        <a href="freelancer_dashboard.php" class="btn btn-secondary btn-sm mb-3">Back</a>
        <table class="table table-striped table-hover table-bordered align-middle">
          <tr>
            <th>Project</th>
            <th>Bid Amount (₹)</th>
            <th>Days</th>
            <th>Status</th>
          </tr>
          <?php while ($b = $bids->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $b['project_title']; ?></td>
            <td><?php echo $b['bid_amount']; ?></td>
            <td><?php echo $b['days_to_complete']; ?></td>
            <td>
              <span class="badge
                <?php echo $b['status']=='accepted' ? 'bg-success' :
                            ($b['status']=='rejected' ? 'bg-danger' : 'bg-secondary'); ?>">
                <?php echo $b['status']; ?>
              </span>
            </td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
