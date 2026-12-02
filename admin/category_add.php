<?php
	include 'includes/session.php';
	include 'includes/slugify.php';

	if(isset($_POST['add'])){
		$name = trim($_POST['name'] ?? '');
		$slug = slugify($name);

		$conn = $pdo->open();

		$stmt = $conn->prepare("SELECT COUNT(*) AS numrows FROM category WHERE name=:name");
		$stmt->execute(['name'=>$name]);
		$row = $stmt->fetch();

		if($row['numrows'] > 0){
			$_SESSION['error'] = 'Category already exist';
		}
		else{
			$iconFilename = '';
			if(!empty($_FILES['icon']['name'])){
				$ext = pathinfo($_FILES['icon']['name'], PATHINFO_EXTENSION);
				$iconFilename = 'cat_icon_' . time() . '_' . rand(100,999) . '.' . $ext;
				move_uploaded_file($_FILES['icon']['tmp_name'], '../images/' . $iconFilename);
			}
			try{
				$stmt = $conn->prepare("INSERT INTO category (name, cat_slug, icon) VALUES (:name, :slug, :icon)");
				$stmt->execute(['name'=>$name, 'slug'=>$slug, 'icon'=>$iconFilename]);
				$_SESSION['success'] = 'Category added successfully';
			}
			catch(PDOException $e){
				$_SESSION['error'] = $e->getMessage();
			}
		}

		$pdo->close();
	}
	else{
		$_SESSION['error'] = 'Fill up category form first';
	}

	header('location: category.php');
?>
