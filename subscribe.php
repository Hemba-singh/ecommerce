<?php
include 'includes/session.php';

$redirect = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

if (isset($_POST['subscribe'])) {
	$email = trim($_POST['email'] ?? '');
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$_SESSION['error'] = 'Please enter a valid email address.';
	} else {
		$conn = $pdo->open();
		try {
			$stmt = $conn->prepare("SELECT COUNT(*) FROM newsletter_subscribers WHERE email = :email");
			$stmt->execute(['email' => $email]);
			if ($stmt->fetchColumn() > 0) {
				$_SESSION['success'] = 'You are already subscribed to akoimart updates.';
			} else {
				$stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
				$stmt->execute(['email' => $email]);
				$_SESSION['success'] = 'Thank you for subscribing to akoimart!';
			}
		} catch (PDOException $e) {
			$_SESSION['error'] = 'Could not subscribe right now: ' . $e->getMessage();
		}
		$pdo->close();
	}
}

header('location: ' . $redirect);
exit();
?>
