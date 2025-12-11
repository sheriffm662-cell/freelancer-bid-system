<?php
session_start();
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND role='freelancer'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['freelancer_id'] = $user['id'];
            header("Location: freelancer_dashboard.php");
            exit();
        } else {
            $message = "Wrong password";
        }
    } else {
        $message = "Freelancer not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Freelancer Login</h3>
    <?php if ($message) echo "<div class='alert alert-danger'>$message</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <a href="freelancer_register.php" class="btn btn-link">New freelancer? Register</a>
    </form>
</div>
</body>
</html>
