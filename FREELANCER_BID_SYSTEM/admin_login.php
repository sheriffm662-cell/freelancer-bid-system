<?php
session_start();
include 'config.php';
include 'header.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $message = "Invalid admin credentials";
    }
}
?>
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card card-shadow">
      <div class="card-body">
        <h3 class="mb-3">Admin Login</h3>
        <?php if ($message) echo "<div class='alert alert-danger'>$message</div>"; ?>
        <form method="post">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-warning w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
