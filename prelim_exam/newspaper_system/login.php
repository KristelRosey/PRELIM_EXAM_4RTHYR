<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['user'] = $result->fetch_assoc();


        if ($_SESSION['user']['role'] === 'admin') {
            header("Location: categories.php");
        } else {
            header("Location: news_feed.php"); 
        }
        exit;
    } else {
        $error = "Invalid login.";
    }
}
?>
<?php include '../attendance_system/navbar.php'; ?>

<h2>Login</h2>
<form method="POST">
    <input type="email" name="email" class="form-control" placeholder="Email" required><br>
    <input type="password" name="password" class="form-control" placeholder="Password" required><br>
    <button type="submit" class="btn btn-primary">Login</button>
</form>
<?php if(isset($error)) echo "<p class='alert alert-danger'>$error</p>"; ?>
