<?php
include 'includes/session.php';

$uid = isset($_SESSION['user']) ? (int)($user['id'] ?? 0) : 0;
$conn = $pdo->open();
$list = akoimart_get_notifications($conn, $uid, 10);
$pdo->close();

$pushItems = [];
foreach ($list as $item) {
	if ((int)$item['is_push'] === 1) {
		$pushItems[] = [
			'key' => (int)$item['id'] . '_' . $item['created_at'],
			'title' => $item['title'],
			'message' => $item['message'],
			'type' => $item['type'],
			'link_url' => $item['link_url'] ?: 'deals.php',
		];
	}
}

header('Content-Type: application/json');
echo json_encode(['notifications' => $pushItems]);
?>
