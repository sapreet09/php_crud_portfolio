<?php
session_start();
include_once("connection.php");

if(isset($_POST['submit'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if(empty($user) || empty($pass)) {
        $error = "Both fields are required.";
    } else {
        $stmt = $mysqli->prepare("SELECT * FROM login WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if($row && md5($pass) === $row['password']) {
            $_SESSION['valid'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['id'];
            header("Location:index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
