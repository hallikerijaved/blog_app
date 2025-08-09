<?php
require_once 'config.php';

// fetch posts with author username
$stmt = $pdo->query('
    SELECT posts.id, posts.title, posts.content, posts.created_at, posts.user_id, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
');
$posts = $stmt->fetchAll();

require 'header.php';
?>
<h2>All Posts</h2>

<?php if(!$posts): ?>
  <p>No posts yet. <?php if(is_logged_in()): ?><a href="create.php">Create one</a><?php endif; ?></p>
<?php else: ?>
  <?php foreach($posts as $post): ?>
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title"><?= e($post['title']) ?></h5>
        <h6 class="card-subtitle mb-2 text-muted">by <?= e($post['username']) ?> on <?= e($post['created_at']) ?></h6>
        <p class="card-text"><?= nl2br(e($post['content'])) ?></p>
        <?php if(is_logged_in() && $_SESSION['user_id'] == $post['user_id']): ?>
          <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require 'footer.php'; ?>
