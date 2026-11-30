<?php
	include 'includes/session.php';

	if(isset($_POST['delete'])){
		$id = (int)$_POST['id'];

		$conn = $pdo->open();
		try{
			$stmt = $conn->prepare("DELETE FROM details WHERE sales_id = :id");
			$stmt->execute(['id' => $id]);

			$stmt = $conn->prepare("DELETE FROM sales WHERE id = :id");
			$stmt->execute(['id' => $id]);

			$_SESSION['success'] = 'Order deleted successfully.';
		}
		catch(PDOException $e){
			$_SESSION['error'] = $e->getMessage();
		}
		$pdo->close();
	}

	header('location: sales.php');
	exit();
?>
