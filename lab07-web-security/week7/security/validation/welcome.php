<?php
// Server-side validation: never trust what the browser sends
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$errors = [];

if ($name === '' || strlen($name) > 10) {
    $errors[] = 'Name must be 1 to 10 characters';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'Invalid email address';
}

if (empty($errors)) {
    echo 'Welcome ' . htmlspecialchars($name);
} else {
    echo 'The server rejected your data:<br>' . implode('<br>', $errors);
}
