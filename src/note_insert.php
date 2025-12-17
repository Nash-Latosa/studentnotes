<?php

session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../public/login.php');
    exit;
}
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$errors = [];
$old = ['title' => $title, 'content' => $content];
if ($title === '' || $content === '') {
    $errors[] = 'Both title and content are required.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/new_note.php');
    exit;
}
$stmt = $pdo->prepare('INSERT INTO notes (user_id,title,content) VALUES 
(?,?,?)');
$stmt->execute([$_SESSION['user_id'], $title, $content]);
header('Location: ../public/dashboard.php');
exit;