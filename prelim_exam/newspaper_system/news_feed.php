<?php
session_start();
include 'db.php';
include '../attendance_system/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>News Feed</h2>


  <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'student'): ?>
    <a href="submit_article.php" class="btn btn-primary">➕ Submit Article</a>
  <?php elseif (!isset($_SESSION['user'])): ?>
   
    <a href="login.php" class="btn btn-outline-secondary">Log in to submit</a>
  <?php endif; ?>
</div>

<?php

$res = $conn->query("
    SELECT a.id, a.title, a.content, a.created_at, u.name, c.category_name
    FROM articles a
    JOIN users u ON a.user_id = u.id
    JOIN categories c ON a.category_id = c.id
    ORDER BY a.created_at DESC
");

if (!$res) {
    echo '<div class="alert alert-danger">DB error: ' . htmlspecialchars($conn->error) . '</div>';
} else {
    while ($row = $res->fetch_assoc()) {
        $title = htmlspecialchars($row['title']);
        $category = htmlspecialchars($row['category_name']);
        $author = htmlspecialchars($row['name']);
        $content = nl2br(htmlspecialchars($row['content']));
        $created = htmlspecialchars($row['created_at']);

        echo "<div class='card mb-3 p-3'>";
        echo "  <div class='d-flex justify-content-between'>";
        echo "    <h4 class='mb-1'>{$title} <small class='text-muted'>({$category})</small></h4>";
        echo "    <small class='text-muted'>{$created}</small>";
        echo "  </div>";
        echo "  <p class='mt-2'>{$content}</p>";
        echo "  <p><small>By {$author}</small></p>";
        echo "</div>";
    }
}
?>
