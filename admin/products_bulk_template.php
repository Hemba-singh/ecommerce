<?php
include 'includes/session.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=akoimart_products_template.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['name', 'category', 'price', 'stock', 'badge', 'is_featured', 'description', 'photo']);
fputcsv($out, ['Sample Ultrabook 14"', 'Laptops', '749.00', '20', 'New', '1', '<p>Lightweight 14-inch laptop with SSD storage.</p>', '']);
fputcsv($out, ['Sample Smartphone Pro', 'Smart Phones', '599.00', '35', 'Sale', '1', '<p>6.5-inch OLED display and fast charging.</p>', '']);
fclose($out);
exit();
?>
