<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');
$newHash = password_hash('admin', PASSWORD_BCRYPT);
$st = $pdo->prepare('UPDATE tbl_user SET password = ? WHERE id = 1');
$st->execute([$newHash]);
echo 'Password admin updated. Hash: ' . $newHash . PHP_EOL;
