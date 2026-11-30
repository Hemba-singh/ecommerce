<?php
	include 'includes/session.php';

	if (!isset($_SESSION['user'])) {
		header('location: login.php');
		exit();
	}

	if(isset($_GET['pay']) || isset($_POST['place_order'])){
		$isCod = isset($_POST['place_order']);
		$payid = $isCod ? ('AKO-' . strtoupper(substr(md5(uniqid('', true)), 0, 10))) : $_GET['pay'];
		$paymentMethod = $isCod ? trim($_POST['payment_method'] ?? 'Cash on Delivery') : 'PayPal';
		$shippingAddress = $isCod ? trim($_POST['shipping_address'] ?? ($user['address'] ?? '')) : ($user['address'] ?? '');
		$pincode = $isCod ? trim($_POST['pincode'] ?? '') : '';
		$phone = $isCod ? trim($_POST['phone'] ?? ($user['contact_info'] ?? '')) : ($user['contact_info'] ?? '');
		$notes = $isCod ? trim($_POST['notes'] ?? '') : '';
		$date = date('Y-m-d');

		$conn = $pdo->open();

		try{
			$cartStmt = $conn->prepare("SELECT cart.*, products.id AS pid, products.price FROM cart LEFT JOIN products ON products.id=cart.product_id WHERE user_id=:user_id");
			$cartStmt->execute(['user_id'=>$user['id']]);
			$cartItems = $cartStmt->fetchAll();

			if (empty($cartItems)) {
				$_SESSION['error'] = 'Your cart is empty.';
				$pdo->close();
				header('location: cart_view.php');
				exit();
			}

			$orderSubtotal = 0.0;
			foreach ($cartItems as $ci) {
				$orderSubtotal += (float)$ci['price'] * (int)$ci['quantity'];
			}
			$shipInfo = akoimart_calculate_shipping($conn, 0, $pincode, $orderSubtotal);
			$shippingCharge = (float)($shipInfo['charge'] ?? 0.0);

			$stmt = $conn->prepare("INSERT INTO sales (user_id, pay_id, sales_date, status, payment_method, shipping_address, pincode, shipping_charge, phone, notes) VALUES (:user_id, :pay_id, :sales_date, :status, :payment_method, :shipping_address, :pincode, :shipping_charge, :phone, :notes)");
			$stmt->execute([
				'user_id' => $user['id'],
				'pay_id' => $payid,
				'sales_date' => $date,
				'status' => 'Pending',
				'payment_method' => $paymentMethod,
				'shipping_address' => $shippingAddress,
				'pincode' => $pincode,
				'shipping_charge' => $shippingCharge,
				'phone' => $phone,
				'notes' => $notes
			]);
			$salesid = $conn->lastInsertId();
			
			foreach($cartItems as $row){
				$stmt = $conn->prepare("INSERT INTO details (sales_id, product_id, quantity) VALUES (:sales_id, :product_id, :quantity)");
				$stmt->execute(['sales_id'=>$salesid, 'product_id'=>$row['product_id'], 'quantity'=>$row['quantity']]);

				$stockStmt = $conn->prepare("UPDATE products SET stock = GREATEST(0, stock - :qty) WHERE id = :pid");
				$stockStmt->execute(['qty' => (int)$row['quantity'], 'pid' => $row['product_id']]);
			}

			$stmt = $conn->prepare("DELETE FROM cart WHERE user_id=:user_id");
			$stmt->execute(['user_id'=>$user['id']]);

			$_SESSION['success'] = 'Order placed successfully! Reference: ' . htmlspecialchars($payid);
			$pdo->close();
			header('location: track_order.php?order=' . urlencode($payid));
			exit();
		}
		catch(PDOException $e){
			$_SESSION['error'] = $e->getMessage();
		}

		$pdo->close();
	}
	
	header('location: profile.php');
	exit();
?>
