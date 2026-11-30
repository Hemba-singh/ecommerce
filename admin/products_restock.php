<?php
include 'includes/session.php';

if (isset($_POST['restock'])) {
	$id = (int)$_POST['id'];
	$newStock = max(0, (int)$_POST['stock']);
	$notifyCustomers = isset($_POST['notify_customers']);

	$conn = $pdo->open();
	try {
		$stmtP = $conn->prepare("SELECT name, slug FROM products WHERE id = :id LIMIT 1");
		$stmtP->execute(['id' => $id]);
		$prod = $stmtP->fetch();

		$stmt = $conn->prepare("UPDATE products SET stock = :stock WHERE id = :id");
		$stmt->execute(['stock' => $newStock, 'id' => $id]);

		if ($notifyCustomers && $prod && $newStock > 0) {
			$insN = $conn->prepare("INSERT INTO cms_notifications (title, message, type, link_url, target_user_id, is_push, is_active) VALUES (:title, :msg, 'Restock', :url, 0, 1, 1)");
			$insN->execute([
				'title' => 'Back in Stock: ' . $prod['name'],
				'msg' => $prod['name'] . ' is restocked (' . $newStock . ' available). Order yours now!',
				'url' => 'product.php?product=' . $prod['slug']
			]);
		}

		$_SESSION['success'] = 'Stock updated to ' . $newStock . ($notifyCustomers ? ' and restock notification pushed.' : '.');
	} catch (PDOException $e) {
		$_SESSION['error'] = $e->getMessage();
	}
	$pdo->close();
}

header('location: products.php');
exit();
?>
