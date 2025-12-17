<?php

session_start();
require_once __DIR__ . '/../config/config.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = $_SESSION['user_id'];


$stmt = $pdo->prepare('SELECT id, title, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$uid]);
$notes = $stmt->fetchAll();
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dashboard - Student Notes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
        <p><a href="new_note.php" class="btn">New Note</a> <a href="logout.php" class="btn">Logout</a></p>


        <?php if (count($notes) === 0): ?>
            <p>No notes yet. Click <a href="new_note.php">New Note</a> to create one.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notes as $n): ?>
                        <tr>
                            <td><?= htmlspecialchars($n['title']) ?></td>
                            <td><?= htmlspecialchars($n['created_at']) ?></td>
                            <td>
                                <a href="edit_note.php?id=<?= urlencode($n['id']) ?>" class="icon-btn edit">Edit</a>
                                <a href="delete_note.php?id=<?= urlencode($n['id']) ?>" class="icon-btn delete"
                                    onclick="return confirm('Delete this note?')">Delete</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>

</html>