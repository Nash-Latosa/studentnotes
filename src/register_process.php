<?php

session_start();
require_once __DIR__ . '/../config/config.php';


$first = trim($_POST['first_name'] ?? '');
$middle = trim($_POST['middle_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$suffix = trim($_POST['suffix'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';


$errors = [];
$old = ['first_name' => $first, 'middle_name' => $middle, 'last_name' => $last, 'suffix' => $suffix, 'email' => $email];


if ($first === '' || $last === '' || $email === '' || $password === '') {
    $errors[] = 'Please fill the required fields.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address.';
}
if ($password !== $password_confirm) {
    $errors[] = 'Passwords do not match.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}


if (!empty($errors)) {
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/register.php');
    exit;
}



$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $errors[] = 'Email already registered.';
    flash('errors', $errors);
    flash('old', $old);
    header('Location: ../public/register.php');
    exit;
}


$pwHash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare('INSERT INTO users (first_name,middle_name,last_name,suffix,email,password_hash) VALUES (?,?,?,?,?,?)');
$insert->execute([$first, $middle, $last, $suffix, $email, $pwHash]);


flash('success', 'Registration successful! You may now login.');
header('Location: ../public/register.php');
exit;
