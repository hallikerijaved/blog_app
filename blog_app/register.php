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
    $password_confirm = $_POST['password_confirm'] ?? '';

    if($username === '') $errors[] = 'Username required';
    if($password === '') $errors[] = 'Password required';
    if($password !== $password_confirm) $errors[] = 'Passwords do not match';

    if(empty($errors)){
        // check unique username
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if($stmt->fetch()){
            $errors[] = 'Username already taken';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            // auto login
            $user_id = $pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            header('Location: index.php');
            exit;
        }
    }
}
require 'header.php';
?>
<h2>Register</h2>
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
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" type="password" name="password_confirm" required>
  </div>
  <button class="btn btn-primary">Register</button>
</form>
<?php require 'footer.php'; ?>
