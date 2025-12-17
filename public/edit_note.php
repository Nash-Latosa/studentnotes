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
$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ? AND user_id = ? LIMIT 
1');
$stmt->execute([$id, $_SESSION['user_id']]);
$note = $stmt->fetch();
if (!$note) {
    flash('errors', ['Note not found.']);
    header('Location: 
dashboard.php');
    exit;
}
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$prefill = [
    'title' => $old['title'] ?? $note['title'],
    'content' => $old['content'] ?? $note['content']
];
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Note</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Edit Note</h1>
        <?php if ($errors): ?>
            <div class="errors">
                <ul><?php foreach ($errors as
                    $e)
                    echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
            </div><?php endif; ?>
        <form method="post" action="../src/note_update.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <label>Title <input type="text" name="title" value="<?php echo htmlspecialchars($prefill['title']); ?>"></label>
            <label>Content <textarea name="content"><?php echo htmlspecialchars($prefill['content']); ?></textarea></label>
            <button type="submit">Save Changes</button>
        </form>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
    10
</body>

</html>