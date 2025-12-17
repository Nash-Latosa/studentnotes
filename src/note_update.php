<?php

session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../public/login.php');
    exit;
}
$id = intval($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$errors = [];
$old = ['title' => $title, 'content' => $content];
if ($id <= 0 || $title === '' || $content === '') {
    $errors[] = 'Invalid input.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/edit_note.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM notes WHERE id = ? AND user_id = ? LIMIT 
1');
$stmt->execute([$id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    flash('errors', ['Note not found or permission denied.']);
    header('Location: ../public/dashboard.php');
    exit;
}
$upd = $pdo->prepare('UPDATE notes SET title = ?, content = ? WHERE id = ?');
$upd->execute([$title, $content, $id]);
header('Location: ../public/dashboard.php');
exit;