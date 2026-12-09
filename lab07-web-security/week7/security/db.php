<?php
$pdo = new PDO('mysql:host=localhost;dbname=security_demo;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
