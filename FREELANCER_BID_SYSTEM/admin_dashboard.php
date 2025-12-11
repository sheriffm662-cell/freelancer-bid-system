<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
include 'config.php';
include 'header.php';

// users
$users = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");

// projects
$projects = $conn->query("
    SELECT projects.*, users.username AS client_name
    FROM projects
    JOIN users ON projects.client_id = users.id
    ORDER BY projects.created_at DESC
");

// bids
$bids = $conn->query("
    SELECT bids.*, 
           projects.title AS project_title,
           u_client.username AS client_name,
           u_free.username AS freelancer_name
    FROM bids
    JOIN projects ON bids.project_id = projects.id
    JOIN users AS u_free ON bids.freelancer_id = u_free.id
    JOIN users AS u_client ON projects.client_id = u_client.id
    ORDER BY bids.created_at DESC
");
?>
<div class="row">
  <div class="col-12">
    <div class="card card-shadow mb-4">
      <div class="card-body d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Admin Dashboard</h3>
        <div>
          <span class="me-3">Logged in as: <strong><?php echo $_SESSION['admin']; ?></strong></span>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<ul class="nav nav-tabs mb-3" id="adminTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">Users</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="projects-tab" data-bs-toggle="tab" data-bs-target="#projects" type="button" role="tab">Projects</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="bids-tab" data-bs-toggle="tab" data-bs-target="#bids" type="button" role="tab">Bids</button>
  </li>
</ul>

<div class="tab-content" id="adminTabContent">

  <!-- Users tab -->
  <div class="tab-pane fade show active" id="users" role="tabpanel">
    <div class="card card-shadow">
      <div class="card-body">
        <h5 class="mb-3">All Users</h5>
        <table class="table table-striped table-hover table-bordered align-middle">
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created</th>
          </tr>
          <?php while ($u = $users->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['username']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><span class="badge bg-secondary"><?php echo $u['role']; ?></span></td>
            <td><?php echo $u['created_at']; ?></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>

  <!-- Projects tab -->
  <div class="tab-pane fade" id="projects" role="tabpanel">
    <div class="card card-shadow">
      <div class="card-body">
        <h5 class="mb-3">All Projects</h5>
        <table class="table table-striped table-hover table-bordered align-middle">
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Client</th>
            <th>Budget (₹)</th>
            <th>Status</th>
            <th>Created</th>
          </tr>
          <?php while ($p = $projects->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['title']; ?></td>
            <td><?php echo $p['client_name']; ?></td>
            <td><?php echo $p['budget']; ?></td>
            <td>
              <span class="badge
                <?php echo $p['status']=='open' ? 'bg-success' :
                          ($p['status']=='awarded' ? 'bg-primary' : 'bg-secondary'); ?>">
                <?php echo $p['status']; ?>
              </span>
            </td>
            <td><?php echo $p['created_at']; ?></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>

  <!-- Bids tab -->
  <div class="tab-pane fade" id="bids" role="tabpanel">
    <div class="card card-shadow">
      <div class="card-body">
        <h5 class="mb-3">All Bids</h5>
        <table class="table table-striped table-hover table-bordered align-middle">
          <tr>
            <th>ID</th>
            <th>Project</th>
            <th>Client</th>
            <th>Freelancer</th>
            <th>Amount (₹)</th>
            <th>Days</th>
            <th>Status</th>
            <th>Created</th>
          </tr>
          <?php while ($b = $bids->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $b['id']; ?></td>
            <td><?php echo $b['project_title']; ?></td>
            <td><?php echo $b['client_name']; ?></td>
            <td><?php echo $b['freelancer_name']; ?></td>
            <td><?php echo $b['bid_amount']; ?></td>
            <td><?php echo $b['days_to_complete']; ?></td>
            <td>
              <span class="badge
                <?php echo $b['status']=='accepted' ? 'bg-success' :
                            ($b['status']=='rejected' ? 'bg-danger' : 'bg-secondary'); ?>">
                <?php echo $b['status']; ?>
              </span>
            </td>
            <td><?php echo $b['created_at']; ?></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>
