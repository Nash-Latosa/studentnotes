<?php

session_start();
require_once __DIR__ . '/../config/config.php';
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Student Notes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Login</h1>


        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul><?php foreach ($errors as $e)
                    echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
            </div>
        <?php endif; ?>


        <form method="post" action="../src/login_process.php">
            <label>Email <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                    required></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register</a>.</p>
    </div>
</body>

</html>