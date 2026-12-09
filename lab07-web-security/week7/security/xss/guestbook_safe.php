<?php
// SAFE guestbook - every value is escaped with htmlspecialchars()
include '../db.php';

if (isset($_POST['message'])) {
    $stmt = $pdo->prepare('INSERT INTO guestbook (name, message) VALUES (:name, :message)');
    $stmt->execute(['name' => $_POST['name'], 'message' => $_POST['message']]);
    header('Location: guestbook_safe.php');
    exit;
}
$messages = $pdo->query('SELECT * FROM guestbook')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Guestbook (safe)</title></head>
<body>
    <h2>Guestbook (safe)</h2>
    <?php foreach ($messages as $m): ?>
        <p><b><?= htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8') ?>:</b> <?= htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>

    <form method="post">
        Name: <input type="text" name="name"><br>
        Message: <textarea name="message"></textarea><br>
        <input type="submit" value="Post">
    </form>
</body>
</html>
