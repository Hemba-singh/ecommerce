<?php
	include 'includes/session.php';
	include 'includes/slugify.php';

	if(isset($_POST['edit'])){
		$id = (int)$_POST['id'];
		$name = trim($_POST['name'] ?? '');
		$slug = slugify($name);

		$conn = $pdo->open();
		try{
			if(!empty($_FILES['icon']['name'])){
				$ext = pathinfo($_FILES['icon']['name'], PATHINFO_EXTENSION);
				$iconFilename = 'cat_icon_' . time() . '_' . rand(100,999) . '.' . $ext;
				move_uploaded_file($_FILES['icon']['tmp_name'], '../images/' . $iconFilename);
				$stmt = $conn->prepare("UPDATE category SET name=:name, cat_slug=:slug, icon=:icon WHERE id=:id");
				$stmt->execute(['name'=>$name, 'slug'=>$slug, 'icon'=>$iconFilename, 'id'=>$id]);
			} else {
				$stmt = $conn->prepare("UPDATE category SET name=:name, cat_slug=:slug WHERE id=:id");
				$stmt->execute(['name'=>$name, 'slug'=>$slug, 'id'=>$id]);
			}
			$_SESSION['success'] = 'Category updated successfully';
		}
		catch(PDOException $e){
			$_SESSION['error'] = $e->getMessage();
		}
		
		$pdo->close();
	}
	else{
		$_SESSION['error'] = 'Fill up edit category form first';
	}

	header('location: category.php');
?>
