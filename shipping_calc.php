<?php
include 'includes/session.php';

$pincode = trim($_POST['pincode'] ?? ($_GET['pincode'] ?? ''));
$subtotal = isset($_POST['subtotal']) ? (float)$_POST['subtotal'] : (isset($_GET['subtotal']) ? (float)$_GET['subtotal'] : 0.0);

$conn = $pdo->open();
if ($subtotal <= 0 && isset($_SESSION['user'])) {
	$stmt = $conn->prepare("SELECT cart.quantity, products.id AS pid, products.price FROM cart LEFT JOIN products ON products.id = cart.product_id WHERE cart.user_id = :uid");
	$stmt->execute(['uid' => $user['id']]);
	foreach ($stmt as $r) {
		$subtotal += (float)$r['price'] * (int)$r['quantity'];
	}
}

$ship = akoimart_calculate_shipping($conn, 0, $pincode, $subtotal);
$pdo->close();

$sym = $cms['currency_symbol'] ?? '$';
$ship['symbol'] = $sym;
$ship['charge_formatted'] = $ship['is_free'] ? 'FREE' : ($sym . ' ' . number_format((float)$ship['charge'], 2));
$ship['total_formatted'] = $sym . ' ' . number_format($subtotal + (float)$ship['charge'], 2);

header('Content-Type: application/json');
echo json_encode($ship);
?>
