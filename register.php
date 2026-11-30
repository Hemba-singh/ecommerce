<?php
	include 'includes/session.php';

	if(isset($_POST['signup'])){
		$firstname = trim($_POST['firstname'] ?? '');
		$lastname = trim($_POST['lastname'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';
		$repassword = $_POST['repassword'] ?? '';

		$_SESSION['firstname'] = $firstname;
		$_SESSION['lastname'] = $lastname;
		$_SESSION['email'] = $email;

		if(empty($firstname) || empty($lastname) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
			$_SESSION['error'] = 'Please enter your full name and a valid email address.';
			header('location: signup.php');
			exit();
		}

		if(strlen($password) < 6){
			$_SESSION['error'] = 'Password must be at least 6 characters long.';
			header('location: signup.php');
			exit();
		}

		if($password !== $repassword){
			$_SESSION['error'] = 'Passwords did not match.';
			header('location: signup.php');
			exit();
		}

		$conn = $pdo->open();

		try{
			$stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
			$stmt->execute(['email' => $email]);
			if($stmt->fetch()){
				$_SESSION['error'] = 'An account with this email already exists.';
				$pdo->close();
				header('location: signup.php');
				exit();
			}

			$now = date('Y-m-d');
			$hashed = password_hash($password, PASSWORD_DEFAULT);
			$set = '123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$code = substr(str_shuffle($set), 0, 12);

			$stmt = $conn->prepare("INSERT INTO users (email, password, type, firstname, lastname, address, contact_info, photo, status, activate_code, reset_code, created_on) VALUES (:email, :password, 0, :firstname, :lastname, '', '', '', 1, :code, '', :now)");
			$stmt->execute([
				'email' => $email,
				'password' => $hashed,
				'firstname' => $firstname,
				'lastname' => $lastname,
				'code' => $code,
				'now' => $now
			]);
			$userid = $conn->lastInsertId();

			unset($_SESSION['firstname'], $_SESSION['lastname'], $_SESSION['email']);

			$_SESSION['user'] = $userid;
			$_SESSION['success'] = 'Welcome to ' . ($cms['site_name'] ?? 'akoimart') . '! Your account has been created.';
			$pdo->close();
			$redirect = trim($_POST['redirect'] ?? '');
			if ($redirect !== '' && strpos($redirect, 'http') !== 0 && strpos($redirect, '//') !== 0) {
				header('location: ' . $redirect);
			} else {
				header('location: index.php');
			}
			exit();
		}
		catch(PDOException $e){
			$_SESSION['error'] = 'Could not create account: ' . $e->getMessage();
			$pdo->close();
			header('location: signup.php');
			exit();
		}
	}
	else{
		$_SESSION['error'] = 'Please fill up the signup form first.';
		header('location: signup.php');
		exit();
	}
?>
