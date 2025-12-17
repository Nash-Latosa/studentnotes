<?php

session_start();
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../public/login.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: ../public/dashboard.php');
    exit;
}


$stmt = $pdo->prepare('SELECT id FROM notes WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $_SESSION['user_id']]);

if (!$stmt->fetch()) {
    flash('errors', ['Note not found or permission denied.']);
    header('Location: ../public/dashboard.php');
    exit;
}

$del = $pdo->prepare('DELETE FROM notes WHERE id = ?');
$del->execute([$id]);

header('Location: ../public/dashboard.php');
exit;
