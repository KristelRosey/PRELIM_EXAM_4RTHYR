<?php
session_start();
include 'db.php';
include '../attendance_system/navbar.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("<div class='alert alert-danger'>Access denied. Please log in as a student.</div>");
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $user_id = (int)$_SESSION['user']['id'];

    if ($title === '' || $content === '' || $category_id <= 0) {
        $error = "Please fill all fields and select a category.";
    } else {
        $stmt = $conn->prepare("INSERT INTO articles (user_id, title, content, category_id) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("issi", $user_id, $title, $content, $category_id);
            if ($stmt->execute()) {
                $success = "Article submitted successfully.";
                
            } else {
                $error = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    }
}


$cats = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Submit Article</h2>
  <a href="news_feed.php" class="btn btn-secondary">← Back to News Feed</a>
</div>

<?php if ($success): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST" class="p-3 border rounded" style="max-width:900px;">
  <div class="form-group">
    <label>Title</label>
    <input type="text" name="title" class="form-control" required value="<?php echo isset($_POST['title'])?htmlspecialchars($_POST['title']):''; ?>">
  </div>

  <div class="form-group">
    <label>Content</label>
    <textarea name="content" class="form-control" rows="8" required><?php echo isset($_POST['content'])?htmlspecialchars($_POST['content']):''; ?></textarea>
  </div>

  <div class="form-group">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
      <option value="">-- Select category --</option>
      <?php
        if ($cats && $cats->num_rows) {
            while ($c = $cats->fetch_assoc()) {
                $sel = (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : '';
                echo "<option value='".(int)$c['id']."' $sel>".htmlspecialchars($c['category_name'])."</option>";
            }
        } else {
            echo "<option value=''>No categories yet</option>";
        }
      ?>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Submit</button>
  <a href="news_feed.php" class="btn btn-link">Cancel</a>
</form>
