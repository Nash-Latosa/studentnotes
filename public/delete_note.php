<?php

session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Delete Note</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Delete Note</h1>
        <p>Are you sure you want to delete this note?</p>
        <form method="post" action="../src/note_delete.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <button type="submit">Yes, Delete</button>
            <a href="dashboard.php">Cancel</a>
        </form>
    </div>
</body>

</html>