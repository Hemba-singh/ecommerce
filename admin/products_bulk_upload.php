<?php
include 'includes/session.php';
include 'includes/slugify.php';

if (!isset($_POST['bulk_upload'])) {
	$_SESSION['error'] = 'Please select a CSV file to upload.';
	header('location: products.php');
	exit();
}

if (empty($_FILES['csv_file']['tmp_name']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
	$_SESSION['error'] = 'File upload failed. Please try again.';
	header('location: products.php');
	exit();
}

$ext = strtolower(pathinfo($_FILES['csv_file']['name'] ?? '', PATHINFO_EXTENSION));
if ($ext !== 'csv') {
	$_SESSION['error'] = 'Please upload a valid .csv file.';
	header('location: products.php');
	exit();
}

$handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
if (!$handle) {
	$_SESSION['error'] = 'Could not read uploaded CSV file.';
	header('location: products.php');
	exit();
}

$header = fgetcsv($handle);
if (!$header) {
	fclose($handle);
	$_SESSION['error'] = 'CSV file is empty.';
	header('location: products.php');
	exit();
}

$colMap = [];
foreach ($header as $idx => $colName) {
	$clean = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$colName)));
	$colMap[$clean] = $idx;
}

if (!isset($colMap['name']) || !isset($colMap['price'])) {
	fclose($handle);
	$_SESSION['error'] = 'CSV must include at least "name" and "price" columns.';
	header('location: products.php');
	exit();
}

$conn = $pdo->open();
$imported = 0;
$skipped = 0;

try {
	$findCatStmt = $conn->prepare("SELECT id FROM category WHERE id = :id OR LOWER(cat_slug) = :slug OR LOWER(name) = :name LIMIT 1");
	$createCatStmt = $conn->prepare("INSERT INTO category (name, cat_slug) VALUES (:name, :slug)");
	$checkSlugStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE slug = :slug");
	$insertProdStmt = $conn->prepare("INSERT INTO products (category_id, name, description, slug, price, photo, stock, is_featured, badge) VALUES (:category_id, :name, :description, :slug, :price, :photo, :stock, :is_featured, :badge)");

	$defaultCatId = (int)$conn->query("SELECT id FROM category ORDER BY id ASC LIMIT 1")->fetchColumn();

	while (($row = fgetcsv($handle)) !== false) {
		$name = trim((string)($row[$colMap['name']] ?? ''));
		$priceRaw = trim((string)($row[$colMap['price']] ?? ''));

		if ($name === '' || !is_numeric($priceRaw)) {
			$skipped++;
			continue;
		}

		$catVal = isset($colMap['category']) ? trim((string)($row[$colMap['category']] ?? '')) : '';
		$catId = $defaultCatId;

		if ($catVal !== '') {
			$catSlug = slugify($catVal);
			$findCatStmt->execute([
				'id' => ctype_digit($catVal) ? (int)$catVal : -1,
				'slug' => strtolower($catSlug),
				'name' => strtolower($catVal)
			]);
			$foundCat = $findCatStmt->fetchColumn();
			if ($foundCat) {
				$catId = (int)$foundCat;
			} else {
				$createCatStmt->execute(['name' => $catVal, 'slug' => $catSlug]);
				$catId = (int)$conn->lastInsertId();
			}
		}

		$baseSlug = slugify($name);
		$slug = $baseSlug;
		$suffix = 1;
		while (true) {
			$checkSlugStmt->execute(['slug' => $slug]);
			if ((int)$checkSlugStmt->fetchColumn() === 0) {
				break;
			}
			$slug = $baseSlug . '-' . $suffix++;
		}

		$stock = isset($colMap['stock']) && is_numeric($row[$colMap['stock']] ?? '') ? max(0, (int)$row[$colMap['stock']]) : 25;
		$badge = isset($colMap['badge']) ? trim((string)($row[$colMap['badge']] ?? '')) : '';
		$featuredRaw = isset($colMap['is_featured']) ? strtolower(trim((string)($row[$colMap['is_featured']] ?? ''))) : '0';
		$isFeatured = in_array($featuredRaw, ['1', 'true', 'yes'], true) ? 1 : 0;
		$description = isset($colMap['description']) ? trim((string)($row[$colMap['description']] ?? '')) : '';
		$photo = isset($colMap['photo']) ? trim((string)($row[$colMap['photo']] ?? '')) : '';

		$insertProdStmt->execute([
			'category_id' => $catId,
			'name' => $name,
			'description' => $description !== '' ? $description : $name,
			'slug' => $slug,
			'price' => (float)$priceRaw,
			'photo' => $photo,
			'stock' => $stock,
			'is_featured' => $isFeatured,
			'badge' => $badge
		]);
		$imported++;
	}

	$_SESSION['success'] = "Bulk upload complete: {$imported} product(s) imported" . ($skipped > 0 ? ", {$skipped} row(s) skipped." : ".");
} catch (PDOException $e) {
	$_SESSION['error'] = 'Bulk upload failed: ' . $e->getMessage();
}

fclose($handle);
$pdo->close();
header('location: products.php');
exit();
?>
