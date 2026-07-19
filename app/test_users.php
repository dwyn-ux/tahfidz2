<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');
$st = $pdo->query('SELECT id, username, email, account_type, password FROM tbl_user LIMIT 5');
foreach ($st as $r) {
    echo 'id=' . $r['id'] . ' | user=' . $r['username'] . ' | email=' . $r['email'] . ' | type=' . $r['account_type'] . ' | pass=' . substr($r['password'], 0, 40) . '...' . PHP_EOL;
}
