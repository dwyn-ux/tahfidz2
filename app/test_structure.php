<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');

// Cek struktur tbl_siswa_has_surah
$st = $pdo->query('DESCRIBE tbl_siswa_has_surah');
echo "=== tbl_siswa_has_surah ===\n";
foreach ($st as $r) echo implode(' | ', $r) . PHP_EOL;

// Cek struktur tbl_surah
$st = $pdo->query('DESCRIBE tbl_surah');
echo "=== tbl_surah ===\n";
foreach ($st as $r) echo implode(' | ', $r) . PHP_EOL;

// Cek sample data tbl_surah
$st = $pdo->query('SELECT id, surah_name, total_ayat FROM tbl_surah LIMIT 5');
echo "=== Sample surah ===\n";
foreach ($st as $r) echo $r['id'] . ' | ' . $r['surah_name'] . ' | ' . $r['total_ayat'] . PHP_EOL;

// Total ayat dari tbl_surah
$st = $pdo->query('SELECT SUM(total_ayat) as total FROM tbl_surah');
$row = $st->fetch();
echo "Total ayat seluruh Al-Quran: " . $row['total'] . PHP_EOL;
