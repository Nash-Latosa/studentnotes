<?php

session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>New Note - Student Notes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Create Note</h1>
        <?php if ($errors): ?>
            <div class="errors">
                <ul><?php foreach ($errors as
                    $e)
                    echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
            </div><?php endif; ?>
        <form method="post" action="../src/note_insert.php">
            <label>Title <input type="text" name="title" value="<?=
                htmlspecialchars($old['title'] ?? '') ?>" required></label>
            <label>Content <textarea name="content" rows="8" required><?=
                htmlspecialchars($old['content'] ?? '') ?></textarea></label>
            <button type="submit">Save</button>
        </form>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>

</html>