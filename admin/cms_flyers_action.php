<?php
include 'includes/session.php';

$conn = $pdo->open();

if(isset($_POST['add'])){
	$section = trim($_POST['section'] ?? 'top_grid');
	$theme = trim($_POST['theme'] ?? 'green');
	$title = trim($_POST['title'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'deals.php');
	$sort_order = (int)($_POST['sort_order'] ?? 1);
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	$new_filename = '';
	if(!empty($_FILES['image']['name'])){
		$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
		$new_filename = 'flyer_' . time() . '_' . rand(100,999) . '.' . $ext;
		move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_filename);
	}

	try{
		$stmt = $conn->prepare("INSERT INTO cms_flyers (section, tag_text, tag_icon, title, subtitle, cta_text, link_url, image, theme, sort_order, is_active) VALUES (:section, '', 'fa-tag', :title, '', '', :link_url, :image, :theme, :sort_order, :is_active)");
		$stmt->execute([
			'section' => $section,
			'title' => $title,
			'link_url' => $link_url,
			'image' => $new_filename,
			'theme' => $theme,
			'sort_order' => $sort_order,
			'is_active' => $is_active
		]);
		$_SESSION['success'] = 'Poster added successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['edit'])){
	$id = (int)$_POST['id'];
	$section = trim($_POST['section'] ?? 'top_grid');
	$theme = trim($_POST['theme'] ?? 'green');
	$title = trim($_POST['title'] ?? '');
	$link_url = trim($_POST['link_url'] ?? 'deals.php');
	$sort_order = (int)($_POST['sort_order'] ?? 1);
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		if(!empty($_FILES['image']['name'])){
			$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
			$new_filename = 'flyer_' . time() . '_' . rand(100,999) . '.' . $ext;
			move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_filename);
			$stmt = $conn->prepare("UPDATE cms_flyers SET section=:section, title=:title, link_url=:link_url, image=:image, theme=:theme, sort_order=:sort_order, is_active=:is_active WHERE id=:id");
			$stmt->execute([
				'section' => $section, 'title' => $title, 'link_url' => $link_url,
				'image' => $new_filename, 'theme' => $theme,
				'sort_order' => $sort_order, 'is_active' => $is_active, 'id' => $id
			]);
		} else {
			$stmt = $conn->prepare("UPDATE cms_flyers SET section=:section, title=:title, link_url=:link_url, theme=:theme, sort_order=:sort_order, is_active=:is_active WHERE id=:id");
			$stmt->execute([
				'section' => $section, 'title' => $title, 'link_url' => $link_url,
				'theme' => $theme, 'sort_order' => $sort_order,
				'is_active' => $is_active, 'id' => $id
			]);
		}
		$_SESSION['success'] = 'Poster updated successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['delete'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("DELETE FROM cms_flyers WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'Poster deleted successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['toggle'])){
	$id = (int)$_POST['id'];
	$next = (int)($_POST['next_active'] ?? 1);
	try{
		$stmt = $conn->prepare("UPDATE cms_flyers SET is_active=:a WHERE id=:id");
		$stmt->execute(['a' => $next, 'id' => $id]);
		$_SESSION['success'] = 'Poster visibility updated.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}

$pdo->close();
header('location: cms_flyers.php');
exit();
?>
