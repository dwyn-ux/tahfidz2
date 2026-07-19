<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');
$st = $pdo->query('SHOW TABLES');
echo "Tables:\n";
foreach ($st as $r) {
    echo ' - ' . implode('', $r) . PHP_EOL;
}
