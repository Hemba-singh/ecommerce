<?php
	include 'includes/conn.php';
	include_once 'includes/cms.php';
	session_start();

	if(isset($_SESSION['admin'])){
		header('location: admin/home.php');
	}

	$conn = $pdo->open();
	akoimart_ensure_columns($conn);
	$cms = akoimart_get_settings($conn);

	if(isset($_SESSION['user'])){
		try{
			$stmt = $conn->prepare("SELECT * FROM users WHERE id=:id");
			$stmt->execute(['id'=>$_SESSION['user']]);
			$user = $stmt->fetch();
		}
		catch(PDOException $e){
			echo "There is some problem in connection: " . $e->getMessage();
		}
	}

	$pdo->close();
?>