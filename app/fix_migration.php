<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ponpesa7_tahfidz', 'ponpesa7_tahfidz', 'thfdz.Ashidiq123');

// Hapus record migrasi yang gagal
$pdo->exec("DELETE FROM migrations WHERE migration LIKE '%ziyadah_reading%'");

// Buat tabel
$pdo->exec("CREATE TABLE IF NOT EXISTS `tbl_ziyadah_reading_deposits` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` BIGINT UNSIGNED NOT NULL,
    `surah_begin_id` BIGINT UNSIGNED NOT NULL,
    `ayat_begin` INT UNSIGNED NOT NULL,
    `surah_end_id` BIGINT UNSIGNED NOT NULL,
    `ayat_end` INT UNSIGNED NOT NULL,
    `memorization_submitted_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`siswa_id`) REFERENCES `tbl_siswa`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`surah_begin_id`) REFERENCES `tbl_surah`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`surah_end_id`) REFERENCES `tbl_surah`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Catat migrasi
$pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2026_07_17_000000_create_ziyadah_reading_deposits_table', 999)");

echo "OK - table created\n";
