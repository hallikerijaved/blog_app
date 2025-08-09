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

// perform delete
$stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
$stmt->execute([$id]);
header('Location: index.php');
exit;
