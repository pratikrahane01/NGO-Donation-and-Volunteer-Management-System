<?php
require __DIR__ . '/../../config/database.php';
$pdo = getDatabase();
$stmt = $pdo->query('SHOW CREATE TABLE tasks');
print_r($stmt->fetch());
