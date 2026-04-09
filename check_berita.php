<?php
require 'app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/bootstrap.php';
$model = new \App\Models\BeritaModel();
$count = $model->countAllResults();
echo "Total articles: " . $count . "\n";
?>
