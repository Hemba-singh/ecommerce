<?php
	include 'includes/session.php';
	$conn = $pdo->open();

	if(isset($_POST['login'])){
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';

		try{
			$stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
			$stmt->execute(['email' => $email]);
			$row = $stmt->fetch();

			if($row){
				if($row['status']){
					if(password_verify($password, $row['password'])){
						if($row['type']){
							$_SESSION['admin'] = $row['id'];
						}
						else{
							$_SESSION['user'] = $row['id'];
							$_SESSION['success'] = 'Welcome back, ' . htmlspecialchars($row['firstname']) . '! You are now signed in.';
						}
					}
					else{
						$_SESSION['error'] = 'Incorrect password.';
					}
				}
				else{
					$_SESSION['error'] = 'Account is not activated.';
				}
			}
			else{
				$_SESSION['error'] = 'No account found with that email address.';
			}
		}
		catch(PDOException $e){
			$_SESSION['error'] = 'Connection error: ' . $e->getMessage();
		}
	}
	else{
		$_SESSION['error'] = 'Please enter your email and password.';
	}

	$pdo->close();

	$redirect = trim($_POST['redirect'] ?? '');
	if ($redirect !== '' && strpos($redirect, 'http') !== 0 && strpos($redirect, '//') !== 0) {
		if (isset($_SESSION['admin'])) {
			header('location: admin/home.php');
		} elseif (isset($_SESSION['user'])) {
			header('location: ' . $redirect);
		} else {
			header('location: login.php');
		}
		exit();
	}

	if (isset($_SESSION['user'])) {
		header('location: index.php');
		exit();
	}

	header('location: login.php');
	exit();
?>
