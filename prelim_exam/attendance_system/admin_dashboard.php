<?php

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: attendance_login.php'); exit;
}
require 'db.php';
include 'navbar.php';

$course_filter = '';
if (!empty($_GET['course'])) {
    $course_filter = $conn->real_escape_string($_GET['course']);
    $course_sql = " WHERE u.course = '{$course_filter}' ";
} else {
    $course_sql = "";
}


$course_list = $conn->query("SELECT DISTINCT course FROM users WHERE role='student'");


$att_q = "SELECT a.*, u.name, u.course, u.year_level
          FROM attendance a
          JOIN users u ON u.id = a.user_id
          {$course_sql}
          ORDER BY a.attend_date DESC, u.course, u.name";
$att_res = $conn->query($att_q);

?>

<div class="container">
  <h3>Admin Dashboard - Attendance Overview</h3>

  <div class="mb-3">
    <form method="GET" class="form-inline">
      <label class="mr-2">Filter by Course:</label>
      <select name="course" class="form-control mr-2">
        <option value="">-- All Courses --</option>
        <?php while($c = $course_list->fetch_assoc()): ?>
            <option value="<?php echo htmlspecialchars($c['course']);?>" <?php if($course_filter==$c['course']) echo 'selected';?>><?php echo htmlspecialchars($c['course']);?></option>
        <?php endwhile; ?>
      </select>
      <button class="btn btn-secondary">Apply</button>
      <a href="admin_dashboard.php" class="btn btn-link">Reset</a>
    </form>
  </div>

  <a href="admin_excuses.php" class="btn btn-info mb-3">Review Excuse Letters</a>

  <h5>Attendance Records</h5>
  <table class="table table-sm table-bordered">
    <thead><tr><th>Date</th><th>Student</th><th>Course</th><th>Year</th><th>Time In</th><th>Time Out</th><th>Status</th></tr></thead>
    <tbody>
      <?php while($row = $att_res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['attend_date'];?></td>
          <td><?php echo htmlspecialchars($row['name']);?></td>
          <td><?php echo htmlspecialchars($row['course']);?></td>
          <td><?php echo htmlspecialchars($row['year_level']);?></td>
          <td><?php echo $row['time_in'] ?? '-';?></td>
          <td><?php echo $row['time_out'] ?? '-';?></td>
          <td><?php echo $row['status'];?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
        