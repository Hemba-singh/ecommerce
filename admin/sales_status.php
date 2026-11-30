<?php
	include 'includes/session.php';

	if(isset($_POST['update_status'])){
		$id = (int)$_POST['id'];
		$status = trim($_POST['status'] ?? 'Pending');
		$allowed = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
		if(!in_array($status, $allowed)){
			$status = 'Pending';
		}

		$conn = $pdo->open();
		try{
			$stmt = $conn->prepare("UPDATE sales SET status = :status WHERE id = :id");
			$stmt->execute(['status' => $status, 'id' => $id]);
			$_SESSION['success'] = 'Order status updated to ' . htmlspecialchars($status) . '.';
		}
		catch(PDOException $e){
			$_SESSION['error'] = $e->getMessage();
		}
		$pdo->close();
	}

	header('location: sales.php');
	exit();
?>
