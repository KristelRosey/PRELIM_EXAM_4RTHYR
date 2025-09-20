<?php
session_start();
include 'db.php';
include '../attendance_system/navbar.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cat = $_POST['category'];
    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
    echo "<p class='alert alert-success'>Category added!</p>";
}
?>

<h2>Manage Categories</h2>
<form method="POST">
    <input type="text" name="category" class="form-control" placeholder="Category Name" required><br>
    <button type="submit" class="btn btn-success">Add</button>
</form>

<h3>Existing Categories</h3>
<ul>
<?php
$res = $conn->query("SELECT * FROM categories");
while ($row = $res->fetch_assoc()) {
    echo "<li>{$row['category_name']}</li>";
}
?>
</ul>
