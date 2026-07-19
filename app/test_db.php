<?php
try {
    new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');
    echo "OK\n";
} catch (Exception $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
}
