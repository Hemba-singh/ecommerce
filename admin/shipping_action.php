<?php
include 'includes/session.php';

$conn = $pdo->open();

if(isset($_POST['add'])){
	$region_id = (int)($_POST['region_id'] ?? 0);
	$location_name = trim($_POST['location_name'] ?? '');
	$pincode_pattern = trim($_POST['pincode_pattern'] ?? '*');
	$shipping_charge = (float)($_POST['shipping_charge'] ?? 0);
	$free_above = (float)($_POST['free_above'] ?? 0);
	$estimated_days = trim($_POST['estimated_days'] ?? '3-5 Days');
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("INSERT INTO cms_shipping_zones (region_id, location_name, pincode_pattern, shipping_charge, free_above, estimated_days, is_active) VALUES (:rid, :loc, :pin, :chg, :free, :days, :act)");
		$stmt->execute([
			'rid' => $region_id, 'loc' => $location_name, 'pin' => $pincode_pattern,
			'chg' => $shipping_charge, 'free' => $free_above, 'days' => $estimated_days, 'act' => $is_active
		]);
		$_SESSION['success'] = 'Shipping rule added successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['edit'])){
	$id = (int)$_POST['id'];
	$region_id = (int)($_POST['region_id'] ?? 0);
	$location_name = trim($_POST['location_name'] ?? '');
	$pincode_pattern = trim($_POST['pincode_pattern'] ?? '*');
	$shipping_charge = (float)($_POST['shipping_charge'] ?? 0);
	$free_above = (float)($_POST['free_above'] ?? 0);
	$estimated_days = trim($_POST['estimated_days'] ?? '3-5 Days');
	$is_active = isset($_POST['is_active']) ? 1 : 0;

	try{
		$stmt = $conn->prepare("UPDATE cms_shipping_zones SET region_id=:rid, location_name=:loc, pincode_pattern=:pin, shipping_charge=:chg, free_above=:free, estimated_days=:days, is_active=:act WHERE id=:id");
		$stmt->execute([
			'rid' => $region_id, 'loc' => $location_name, 'pin' => $pincode_pattern,
			'chg' => $shipping_charge, 'free' => $free_above, 'days' => $estimated_days, 'act' => $is_active, 'id' => $id
		]);
		$_SESSION['success'] = 'Shipping rule updated successfully.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}
elseif(isset($_POST['delete'])){
	$id = (int)$_POST['id'];
	try{
		$stmt = $conn->prepare("DELETE FROM cms_shipping_zones WHERE id=:id");
		$stmt->execute(['id' => $id]);
		$_SESSION['success'] = 'Shipping rule deleted.';
	}
	catch(PDOException $e){
		$_SESSION['error'] = $e->getMessage();
	}
}

$pdo->close();
header('location: shipping.php');
exit();
?>
