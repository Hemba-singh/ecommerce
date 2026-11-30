<?php
include 'includes/session.php';
include 'includes/slugify.php';

$conn = $pdo->open();

if(isset($_POST['add'])){
	$title = trim($_POST['title'] ?? '');
	$slug = !empty(trim($_POST['slug'] ?? '')) ? slugify(trim($_POST['slug'])) : slugify($title);
	$content = $_POST['content'] ?? '';
	$is_published = isset($_POST['is_published']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("INSERT INTO cms_pages (slug, title, content, is_published) VALUES (:slug, :title, :content, :is_published)");
		$stmt->execute(['slug' => $slug, 'title' => $title, 'content' => $content, 'is_published' => $is_published]);
		$_SESSION['success'] = 'CMS page created successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['edit'])){
	$id = (int)$_POST['id'];
	$title = trim($_POST['title'] ?? '');
	$slug = !empty(trim($_POST['slug'] ?? '')) ? slugify(trim($_POST['slug'])) : slugify($title);
	$content = $_POST['content'] ?? '';
	$is_published = isset($_POST['is_published']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("UPDATE cms_pages SET slug=:slug, title=:title, content=:content, is_published=:is_published WHERE id=:id");
		$stmt->execute(['slug' => $slug, 'title' => $title, 'content' => $content, 'is_published' => $is_published, 'id' => $id]);
		$_SESSION['success'] = 'CMS page updated successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['delete'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("DELETE FROM cms_pages WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'CMS page deleted successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}

$pdo->close();
header('location: cms_pages.php');
exit();
?>
