<?php


session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: attendance_login.php');
    exit;
}
require 'db.php';
include 'navbar.php';

$uid = (int)$_SESSION['user']['id'];
$course = htmlspecialchars($_SESSION['user']['course']);
$year = htmlspecialchars($_SESSION['user']['year']);
$name = htmlspecialchars($_SESSION['user']['name']);


$search_sql = "";
if (!empty($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $q)) {
        $search_sql = " AND attend_date = '{$q}' ";
    } elseif (preg_match('/^\d{4}-\d{2}$/', $q)) {
        $search_sql = " AND DATE_FORMAT(attend_date, '%Y-%m') = '{$q}' ";
    } elseif (preg_match('/^\d{4}$/', $q)) {
        $search_sql = " AND YEAR(attend_date) = '{$q}' ";
    } else {
        
        $search_sql = " AND attend_date LIKE '%{$q}%' ";
    }
}


$att_res = $conn->query("SELECT a.*, el.status AS excuse_status, el.id AS excuse_id
                         FROM attendance a
                         LEFT JOIN excuse_letters el ON el.user_id = a.user_id AND el.attendance_date = a.attend_date
                         WHERE a.user_id = {$uid} {$search_sql}
                         ORDER BY a.attend_date DESC");

?>

<div class="container">
  <h3>Student Dashboard</h3>
  <p><strong><?php echo $name;?></strong> — <?php echo $course;?> — <?php echo $year;?></p>

  <div class="mb-3">
    <form action="time_action.php" method="post" style="display:inline-block;margin-right:6px;">
      <input type="hidden" name="action" value="time_in">
      <button class="btn btn-success">Time In</button>
    </form>

    <form action="time_action.php" method="post" style="display:inline-block;">
      <input type="hidden" name="action" value="time_out">
      <button class="btn btn-warning">Time Out</button>
    </form>
  </div>

  <div class="mb-3">
    <form method="GET" class="form-inline">
      <input type="text" name="q" class="form-control" placeholder="Search (YYYY, YYYY-MM, YYYY-MM-DD)" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):'';?>">
      <button class="btn btn-secondary ml-2">Search</button>
      <a href="student_dashboard.php" class="btn btn-link">Reset</a>
    </form>
  </div>

  <h5>Your Attendance</h5>
  <table class="table table-bordered">
    <thead><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Excuse</th></tr></thead>
    <tbody>
      <?php while($row = $att_res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['attend_date'];?></td>
          <td><?php echo $row['time_in'] ?? '-';?></td>
          <td><?php echo $row['time_out'] ?? '-';?></td>
          <td><?php echo $row['status'];?></td>
          <td>
            <?php if($row['status'] === 'Absent'): ?>
                <?php if($row['excuse_id']): ?>
                    <!-- show status icon -->
                    <?php if($row['excuse_status'] === 'Pending'): ?>
                        <span title="Pending review">🕒 Pending</span>
                    <?php elseif($row['excuse_status'] === 'Approved'): ?>
                        <span title="Approved">✅ Approved</span>
                    <?php else: ?>
                        <span title="Rejected">❌ Rejected</span>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="submit_excuse.php?date=<?php echo $row['attend_date'];?>" class="btn btn-sm btn-outline-primary">Submit Excuse</a>
                <?php endif; ?>
            <?php else: echo '-'; endif;?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
