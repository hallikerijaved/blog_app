<?php
require_once 'config.php';
if(!is_logged_in()){
    header('Location: login.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post){
    exit('Post not found');
}
if($post['user_id'] != $_SESSION['user_id']){
    exit('Unauthorized');
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if($title === '') $errors[] = 'Title required';
    if($content === '') $errors[] = 'Content required';

    if(empty($errors)){
        $stmt = $pdo->prepare('UPDATE posts SET title = ?, content = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$title, $content, $id]);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h2>Edit Post</h2>
<?php if($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" value="<?= e($_POST['title'] ?? $post['title']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="6" required><?= e($_POST['content'] ?? $post['content']) ?></textarea>
  </div>
  <button class="btn btn-primary">Update</button>
</form>

<?php require 'footer.php'; ?>
