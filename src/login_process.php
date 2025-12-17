<?php

session_start();
require_once __DIR__ . '/../config/config.php';


$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$errors = [];
$old = ['email' => $email];


if ($email === '' || $password === '') {
    $errors[] = 'Please fill in both fields.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/login.php');
    exit;
}


$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) {
    $errors[] = 'Email not found.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/login.php');
    exit;
}


if (!password_verify($password, $user['password_hash'])) {
    $errors[] = 'Incorrect password.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/login.php');
    exit;
}



$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
header('Location: ../public/dashboard.php');
exit;