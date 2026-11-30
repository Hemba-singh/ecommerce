<?php
include 'includes/session.php';

$conn = $pdo->open();

if(isset($_POST['add'])){
	$type = trim($_POST['type'] ?? 'Offer');
	$title = trim($_POST['title'] ?? '');
	$message = trim($_POST['message'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'deals.php');
	$target_user_id = (int)($_POST['target_user_id'] ?? 0);
	$is_push = isset($_POST['is_push']) ? 1 : 0;
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("INSERT INTO cms_notifications (title, message, type, link_url, target_user_id, is_push, is_active) VALUES (:title, :message, :type, :link_url, :target_user_id, :is_push, :is_active)");
		$stmt->execute([
			'title' => $title,
			'message' => $message,
			'type' => $type,
			'link_url' => $link_url,
			'target_user_id' => $target_user_id,
			'is_push' => $is_push,
			'is_active' => $is_active
		]);
		$_SESSION['success'] = 'Notification created and pushed.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['edit'])){
	$id = (int)$_POST['id'];
	$type = trim($_POST['type'] ?? 'Offer');
	$title = trim($_POST['title'] ?? '');
	$message = trim($_POST['message'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'deals.php');
	$target_user_id = (int)($_POST['target_user_id'] ?? 0);
	$is_push = isset($_POST['is_push']) ? 1 : 0;
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("UPDATE cms_notifications SET title=:title, message=:message, type=:type, link_url=:link_url, target_user_id=:target_user_id, is_push=:is_push, is_active=:is_active WHERE id=:id");
		$stmt->execute([
			'title' => $title,
			'message' => $message,
			'type' => $type,
			'link_url' => $link_url,
			'target_user_id' => $target_user_id,
			'is_push' => $is_push,
			'is_active' => $is_active,
			'id' => $id
		]);
		$_SESSION['success'] = 'Notification updated.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['toggle'])){
	$id = (int)$_POST['id'];
	$next = (int)($_POST['next_active'] ?? 1);
	try{
		$stmt = $conn->prepare("UPDATE cms_notifications SET is_active=:a WHERE id=:id");
		$stmt->execute(['a' => $next, 'id' => $id]);
		$_SESSION['success'] = 'Notification status updated.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['repush'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("UPDATE cms_notifications SET is_push=1, is_active=1, created_at=NOW() WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'Notification pushed to customers.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['delete'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("DELETE FROM cms_notifications WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'Notification deleted.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}

$pdo->close();
header('location: notifications.php');
exit();
?>
