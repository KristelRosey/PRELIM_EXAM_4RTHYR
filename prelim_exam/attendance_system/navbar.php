<?php

?>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
  .sidebar { width: 250px; position: fixed; height: 100vh; background:#222831; padding:20px; color: #ffffff; }
  .sidebar a { color:#eee; display:block; padding:8px 10px; border-radius:6px; margin-bottom:6px; text-decoration:none; }
  .sidebar a:hover { background:#393e46; color:#fff; text-decoration:none; }
  .content { margin-left:270px; padding:20px; }
</style>

<div class="sidebar">
  <h5>Systems</h5>
  <a href="../attendance_system/attendance_login.php">🟢 Attendance System</a>
   <a href="../newspaper_system/login.php">🟡 School Newspaper</a>
  <a href="#">🔵 Fiverr Clone</a>
  <hr style="border-color:#333;">
  <?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
  <?php if(isset($_SESSION['user'])): ?>
    <div style="font-size:14px; margin-top:8px;">
      Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user']['name']);?></strong><br>
      Role: <?php echo htmlspecialchars($_SESSION['user']['role']);?>
    </div>
    <a href="../attendance_system/logout.php">Logout</a>  
  <?php endif; ?>
</div>
<div class="content">

