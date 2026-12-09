<?php
$password = 'password';

// md5 always gives the same hash for the same word
echo 'md5: ' . md5($password) . '<br>';
echo 'md5 again: ' . md5($password) . '<br><br>';

// a salt is extra random data added before hashing
echo 'md5 with a salt: ' . md5($password . '12$&^') . '<br><br>';

// password_hash() creates and stores a random salt for you
echo 'password_hash: ' . password_hash($password, PASSWORD_DEFAULT) . '<br>';
echo 'password_hash again: ' . password_hash($password, PASSWORD_DEFAULT) . '<br>';
