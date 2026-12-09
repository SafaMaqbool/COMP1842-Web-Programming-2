<?php
// UNSAFE guestbook - messages are printed exactly as people typed them
include '../db.php';

if (isset($_POST['message'])) {
    $stmt = $pdo->prepare('INSERT INTO guestbook (name, message) VALUES (:name, :message)');
    $stmt->execute(['name' => $_POST['name'], 'message' => $_POST['message']]);
    header('Location: guestbook.php');
    exit;
}
$messages = $pdo->query('SELECT * FROM guestbook')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Guestbook (unsafe)</title></head>
<body>
    <h2>Guestbook (unsafe)</h2>
    <?php foreach ($messages as $m): ?>
        <p><b><?= $m['name'] ?>:</b> <?= $m['message'] ?></p>
    <?php endforeach; ?>

    <form method="post">
        Name: <input type="text" name="name"><br>
        Message: <textarea name="message"></textarea><br>
        <input type="submit" value="Post">
    </form>
</body>
</html>
