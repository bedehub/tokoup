<?php
require 'app/Config/Paths.php';
$paths = new Config\Paths();
define('ENVIRONMENT', 'development');
require $paths->systemDirectory . '/bootstrap.php';

$db = \Config\Database::connect();
$db->query("CREATE TABLE IF NOT EXISTS vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(50) UNIQUE NOT NULL,
    nilai DECIMAL(10,2) NOT NULL,
    tipe ENUM('persen', 'tetap') DEFAULT 'tetap',
    min_beli DECIMAL(10,2) DEFAULT 0,
    max_potongan DECIMAL(10,2) DEFAULT 0,
    stok INT DEFAULT 0,
    status ENUM('aktif', 'tidak aktif') DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

echo "Table 'vouchers' created successfully (or already exists).";
?>
