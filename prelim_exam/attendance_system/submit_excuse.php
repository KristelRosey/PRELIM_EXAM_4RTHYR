<?php

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: attendance_login.php'); exit;
}
require 'db.php';
include 'navbar.php';

$uid = (int)$_SESSION['user']['id'];
$date = $_GET['date'] ?? date('Y-m-d');
$msg = '';
$err = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = trim($_POST['reason']);
    $course = $conn->real_escape_string($_SESSION['user']['course'] ?? '');
    $file_path = null;

    
    if (!empty($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowed_ext = ['png','jpg','jpeg','pdf'];
        $max_size = 5 * 1024 * 1024; 

        $f = $_FILES['attachment'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $err = "File upload error (code {$f['error']}).";
        } elseif ($f['size'] > $max_size) {
            $err = "File too large. Max 5MB allowed.";
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext)) {
                $err = "Invalid file type. Allowed: png, jpg, pdf.";
            } else {
                $upload_dir = __DIR__ . '/uploads/excuses/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $new_name = 'excuse_'.$uid.'_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                $fullpath = $upload_dir . $new_name;
                if (move_uploaded_file($f['tmp_name'], $fullpath)) {
                    
                    $file_path = 'uploads/excuses/' . $new_name;
                } else {
                    $err = "Failed to move uploaded file.";
                }
            }
        }
    }

    if (!$err) {
        
        $check = $conn->query("SELECT id FROM excuse_letters WHERE user_id={$uid} AND attendance_date='{$date}' LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $row = $check->fetch_assoc();
            $id = (int)$row['id'];
            if ($file_path) {
                $stmt = $conn->prepare("UPDATE excuse_letters SET reason=?, course=?, file_path=?, status='Pending', submitted_at=NOW(), reviewed_at=NULL, reviewer_id=NULL WHERE id=?");
                $stmt->bind_param("sssi", $reason, $course, $file_path, $id);
            } else {
                $stmt = $conn->prepare("UPDATE excuse_letters SET reason=?, course=?, status='Pending', submitted_at=NOW(), reviewed_at=NULL, reviewer_id=NULL WHERE id=?");
                $stmt->bind_param("ssi", $reason, $course, $id);
            }
            $stmt->execute();
            $msg = "Excuse updated and submitted for review.";
        } else {
            $stmt = $conn->prepare("INSERT INTO excuse_letters (user_id, attendance_date, reason, course, file_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $uid, $date, $reason, $course, $file_path);
            $stmt->execute();
            $msg = "Excuse submitted for review.";
        }
    } else {
        $err = "Error: " . $err;
    }
}


$existing = $conn->query("SELECT * FROM excuse_letters WHERE user_id={$uid} AND attendance_date='{$date}' LIMIT 1");
$ex = $existing && $existing->num_rows ? $existing->fetch_assoc() : null;
?>

<div class="container">
  <h3><?php echo $ex ? 'View / Edit Excuse' : 'Submit Excuse'; ?> for <?php echo htmlspecialchars($date); ?></h3>

  <?php if($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label>Reason</label>
      <textarea name="reason" class="form-control" required><?php echo $ex ? htmlspecialchars($ex['reason']) : '';?></textarea>
    </div>

    <div class="form-group">
      <label>Attachment (PNG/JPG/PDF) — optional (max 5MB)</label>
      <input type="file" name="attachment" class="form-control-file">
      <?php if($ex && $ex['file_path']): ?>
        <div class="mt-2">Existing attachment: <a href="<?php echo htmlspecialchars($ex['file_path']);?>" target="_blank">View file</a></div>
      <?php endif; ?>
    </div>

    <button class="btn btn-primary">Submit</button>
    <a href="student_dashboard.php" class="btn btn-link">Back</a>
  </form>
</div>
