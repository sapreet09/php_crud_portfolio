<?php
session_start();
include_once("connection.php");

if(isset($_POST['Submit'])) {
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $loginId = $_SESSION['id'];

    // validation
    if(empty($name) || empty($qty) || empty($price)) {
        echo "Fields cannot be empty.";
        exit;
    }

    // prepared statement
    $stmt = $mysqli->prepare(
        "INSERT INTO products (name, qty, price, login_id) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("sidi", $name, $qty, $price, $loginId);
    $stmt->execute();
    $stmt->close();

    echo "Product added successfully.";
}
?>
