<?php
require_once 'config.php';
if(is_logged_in()){
    header('Location: index.php');
    exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === '') {
        $errors[] = 'Both fields are required';
    } else {
        $stmt = $pdo->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user['password'])){
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Invalid username or password';
        }
    }
}

require 'header.php';
?>
<h2>Login</h2>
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
    <label class="form-label">Username</label>
    <input class="form-control" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
  </div>
  <button class="btn btn-primary">Login</button>
</form>
<?php require 'footer.php'; ?>
