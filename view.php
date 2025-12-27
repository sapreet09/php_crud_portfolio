<?php
session_start();
if(!isset($_SESSION['valid'])) header('Location: login.php');

include_once("connection.php");

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM products WHERE login_id=? AND name LIKE ? ORDER BY id DESC";
$stmt = $mysqli->prepare($sql);
$like = "%$search%";
$stmt->bind_param("is", $_SESSION['id'], $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Products</h2>
    <form class="mb-3" method="get">
        <input type="text" name="search" placeholder="Search product name" class="form-control" value="<?php echo htmlspecialchars($search); ?>">
    </form>

    <a class="btn btn-success mb-2" href="add.html">Add Product</a>
    <a class="btn btn-secondary mb-2" href="index.php">Home</a>
    <a class="btn btn-danger mb-2" href="logout.php">Logout</a>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price (€)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($res = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($res['name']); ?></td>
                <td><?php echo htmlspecialchars($res['qty']); ?></td>
                <td><?php echo htmlspecialchars($res['price']); ?></td>
                <td>
                    <a class="btn btn-sm btn-warning" href="edit.php?id=<?php echo $res['id']; ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $res['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
