<?php

session_start();
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email = '{$email}' LIMIT 1");
    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
       
        if (md5($password) === $u['password']) {
            $_SESSION['user'] = [
              'id' => $u['id'],
              'name' => $u['name'],
              'email' => $u['email'],
              'role' => $u['role'],
              'course' => $u['course'],
              'year' => $u['year_level']
            ];
            if ($u['role'] === 'admin') header('Location: admin_dashboard.php');
            else header('Location: student_dashboard.php');
            exit;
        } else {
            $msg = "Incorrect password.";
        }
    } else {
        $msg = "No user found with that email.";
    }
}
include 'navbar.php';
?>

<div class="container">
  <h2>Attendance Login</h2>
  <?php if($msg): ?><div class="alert alert-danger"><?php echo $msg; ?></div><?php endif; ?>
  <form method="POST" style="max-width:480px">
    <div class="form-group">
      <label>Email</label>
      <input class="form-control" name="email" required type="email">
    </div>
    <div class="form-group">
      <label>Password</label>
      <input class="form-control" name="password" required type="password">
    </div>
    <button class="btn btn-primary">Login</button>
  </form>

  <hr>
  <p><strong>Demo accounts:</strong><br>
    Admin: admin@school.edu / 12345<br>
    Student: juan@example.com / student1
  </p>
</div>
    