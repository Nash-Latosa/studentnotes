<?php

session_start();
require_once __DIR__ . '/../config/config.php';
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$success = flash('success') ?? null;
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Register - Student Notes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Register</h1>
        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>


        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>


        <form method="post" action="../src/register_process.php">
            <label>First name <input type="text" name="first_name"
                    value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" required></label>
            <label>Middle name <input type="text" name="middle_name"
                    value="<?= htmlspecialchars($old['middle_name'] ?? '') ?>"></label>
            <label>Last name <input type="text" name="last_name" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"
                    required></label>
            <label>Suffix <input type="text" name="suffix" value="<?= htmlspecialchars($old['suffix'] ?? '') ?>"></label>
            <label>Email <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                    required></label>
            <label>Password <input type="password" name="password" required></label>
            <label>Confirm Password <input type="password" name="password_confirm" required></label>
            <button type="submit">Register</button>
        </form>
        <p>Already registered? <a href="login.php">Login here</a>.</p>
    </div>
</body>

</html>