<?php session_start(); ?>
<?php
include_once("connection.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome to PHP Product Management</h2>
    <hr>
    <?php if(isset($_SESSION['valid'])): ?>
        <p>Welcome <strong><?php echo $_SESSION['name']; ?></strong>!
        <a class="btn btn-danger btn-sm" href="logout.php">Logout</a></p>
        <a class="btn btn-success" href="view.php">View & Add Products</a>
    <?php else: ?>
        <p>You must be logged in to view this page.</p>
        <a class="btn btn-primary" href="login.php">Login</a>
        <a class="btn btn-secondary" href="register.php">Register</a>
    <?php endif; ?>
</div>
</body>
</html>
