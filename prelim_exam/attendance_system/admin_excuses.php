<?php

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: attendance_login.php'); exit;
}
require 'db.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
    $id = (int)$_POST['id'];
    $action = $_POST['action'];
    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE excuse_letters SET status='Approved', reviewed_at=NOW(), reviewer_id=? WHERE id=?");
        $stmt->bind_param("ii", $_SESSION['user']['id'], $id);
        $stmt->execute();
        
        $conn->query("UPDATE attendance a JOIN excuse_letters e ON a.user_id=e.user_id AND a.attend_date=e.attendance_date
                      SET a.status='Present' WHERE e.id={$id}");
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE excuse_letters SET status='Rejected', reviewed_at=NOW(), reviewer_id=? WHERE id=?");
        $stmt->bind_param("ii", $_SESSION['user']['id'], $id);
        $stmt->execute();
    }
    header('Location: admin_excuses.php');
    exit;
}

$res = $conn->query("SELECT el.*, u.name, u.course, u.email FROM excuse_letters el JOIN users u ON u.id = el.user_id ORDER BY el.submitted_at DESC");
?>

<div class="container">
  <h3>Excuse Letters - Review</h3>
  <table class="table table-bordered">
    <thead><tr><th>Student</th><th>Course</th><th>Date</th><th>Reason</th><th>Attachment</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['name']);?> (<?php echo htmlspecialchars($r['email']);?>)</td>
          <td><?php echo htmlspecialchars($r['course']);?></td>
          <td><?php echo htmlspecialchars($r['attendance_date']);?></td>
          <td><?php echo nl2br(htmlspecialchars($r['reason']));?></td>
          <td>
            <?php if($r['file_path']): ?>
              <a href="<?php echo htmlspecialchars($r['file_path']);?>" target="_blank">📎 Download/View</a>
            <?php else: echo '-'; endif; ?>
          </td>
          <td><?php echo $r['status'];?></td>
          <td>
            <?php if($r['status'] === 'Pending'): ?>
              <form method="POST" style="display:inline-block;">
                <input type="hidden" name="id" value="<?php echo $r['id'];?>">
                <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
              </form>
              <form method="POST" style="display:inline-block;">
                <input type="hidden" name="id" value="<?php echo $r['id'];?>">
                <button name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
              </form>
            <?php else: echo "Reviewed (" . htmlspecialchars($r['status']) . ")"; endif;?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
