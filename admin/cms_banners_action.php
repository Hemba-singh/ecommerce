<?php
include 'includes/session.php';

$conn = $pdo->open();

if(isset($_POST['add'])){
	$title = trim($_POST['title'] ?? '');
	$subtitle = trim($_POST['subtitle'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'index.php');
	$button_text = trim($_POST['button_text'] ?? 'Shop Now');
	$sort_order = (int)($_POST['sort_order'] ?? 1);
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	$filename = $_FILES['image']['name'] ?? '';
	$new_filename = 'banner1.png';
	if(!empty($filename)){
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		$new_filename = 'banner_' . time() . '.' . $ext;
		move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_filename);
	}

	$mob_filename = '';
	if(!empty($_FILES['mobile_image']['name'])){
		$mext = pathinfo($_FILES['mobile_image']['name'], PATHINFO_EXTENSION);
		$mob_filename = 'banner_mob_' . time() . '_' . rand(100,999) . '.' . $mext;
		move_uploaded_file($_FILES['mobile_image']['tmp_name'], '../images/' . $mob_filename);
	}

	try{
		$stmt = $conn->prepare("INSERT INTO cms_banners (title, subtitle, image, mobile_image, link_url, button_text, sort_order, is_active) VALUES (:title, :subtitle, :image, :mobile_image, :link_url, :button_text, :sort_order, :is_active)");
		$stmt->execute([
			'title' => $title,
			'subtitle' => $subtitle,
			'image' => $new_filename,
			'mobile_image' => $mob_filename,
			'link_url' => $link_url,
			'button_text' => $button_text,
			'sort_order' => $sort_order,
			'is_active' => $is_active
		]);
		$_SESSION['success'] = 'Banner added successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['edit'])){
	$id = (int)$_POST['id'];
	$title = trim($_POST['title'] ?? '');
	$subtitle = trim($_POST['subtitle'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'index.php');
	$button_text = trim($_POST['button_text'] ?? 'Shop Now');
	$sort_order = (int)($_POST['sort_order'] ?? 1);
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		$sets = [
			'title=:title', 'subtitle=:subtitle', 'link_url=:link_url',
			'button_text=:button_text', 'sort_order=:sort_order', 'is_active=:is_active'
		];
		$params = [
			'title' => $title, 'subtitle' => $subtitle,
			'link_url' => $link_url, 'button_text' => $button_text,
			'sort_order' => $sort_order, 'is_active' => $is_active, 'id' => $id
		];

		if(!empty($_FILES['image']['name'])){
			$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
			$new_filename = 'banner_' . time() . '.' . $ext;
			move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_filename);
			$sets[] = 'image=:image';
			$params['image'] = $new_filename;
		}
		if(!empty($_FILES['mobile_image']['name'])){
			$mext = pathinfo($_FILES['mobile_image']['name'], PATHINFO_EXTENSION);
			$mob_filename = 'banner_mob_' . time() . '_' . rand(100,999) . '.' . $mext;
			move_uploaded_file($_FILES['mobile_image']['tmp_name'], '../images/' . $mob_filename);
			$sets[] = 'mobile_image=:mobile_image';
			$params['mobile_image'] = $mob_filename;
		}

		$stmt = $conn->prepare("UPDATE cms_banners SET " . implode(', ', $sets) . " WHERE id=:id");
		$stmt->execute($params);
		$_SESSION['success'] = 'Banner updated successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['delete'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("DELETE FROM cms_banners WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'Banner deleted successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}

$pdo->close();
header('location: cms_banners.php');
exit();
?>
