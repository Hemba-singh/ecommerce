<?php
	include 'includes/session.php';
	$conn = $pdo->open();

	$output = '';
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');

	if(isset($_SESSION['user'])){
		if(isset($_SESSION['cart'])){
			foreach($_SESSION['cart'] as $row){
				$stmt = $conn->prepare("SELECT *, COUNT(*) AS numrows FROM cart WHERE user_id=:user_id AND product_id=:product_id");
				$stmt->execute(['user_id'=>$user['id'], 'product_id'=>$row['productid']]);
				$crow = $stmt->fetch();
				if($crow['numrows'] < 1){
					$stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)");
					$stmt->execute(['user_id'=>$user['id'], 'product_id'=>$row['productid'], 'quantity'=>$row['quantity']]);
				}
				else{
					$stmt = $conn->prepare("UPDATE cart SET quantity=:quantity WHERE user_id=:user_id AND product_id=:product_id");
					$stmt->execute(['quantity'=>$row['quantity'], 'user_id'=>$user['id'], 'product_id'=>$row['productid']]);
				}
			}
			unset($_SESSION['cart']);
		}

		try{
			$total = 0;
			$hasRows = false;
			$stmt = $conn->prepare("SELECT *, cart.id AS cartid FROM cart LEFT JOIN products ON products.id=cart.product_id WHERE user_id=:user");
			$stmt->execute(['user'=>$user['id']]);
			foreach($stmt as $row){
				$hasRows = true;
				$image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
				$subtotal = $row['price']*$row['quantity'];
				$total += $subtotal;
				$output .= "
					<tr>
						<td><button type='button' data-id='".$row['cartid']."' class='btn btn-sm btn-default text-danger cart_delete' title='Remove item'><i class='fa fa-trash-o'></i></button></td>
						<td><img src='".$image."' class='ako-cart-thumb' alt='".htmlspecialchars($row['name'])."'></td>
						<td><a href='product.php?product=".urlencode($row['slug'])."' style='color:var(--ako-ink); font-weight:600;'>".htmlspecialchars($row['name'])."</a></td>
						<td style='font-variant-numeric:tabular-nums;'>".akoimart_format_price($row['price'])."</td>
						<td>
							<div class='input-group input-group-sm'>
								<span class='input-group-btn'>
	            					<button type='button' id='minus' class='btn btn-default minus' data-id='".$row['cartid']."'><i class='fa fa-minus'></i></button>
	            				</span>
	            				<input type='text' class='form-control text-center' value='".$row['quantity']."' id='qty_".$row['cartid']."'>
					            <span class='input-group-btn'>
					                <button type='button' id='add' class='btn btn-default add' data-id='".$row['cartid']."'><i class='fa fa-plus'></i></button>
					            </span>
							</div>
						</td>
						<td style='font-weight:700; font-variant-numeric:tabular-nums;'>".akoimart_format_price($subtotal)."</td>
					</tr>
				";
			}
			if($hasRows){
				$output .= "
					<tr class='ako-cart-total-row'>
						<td colspan='5' align='right'><b>Total</b></td>
						<td style='font-variant-numeric:tabular-nums;'><b>".akoimart_format_price($total)."</b></td>
					</tr>
				";
			}
			else{
				$output .= "
					<tr>
						<td colspan='6' align='center' style='padding:30px 15px; color:var(--ako-muted);'>
							Your cart is empty. <a href='index.php' style='color:var(--ako-primary); font-weight:600;'>Browse products</a>
						</td>
					</tr>
				";
			}

		}
		catch(PDOException $e){
			$output .= $e->getMessage();
		}

	}
	else{
		if(count($_SESSION['cart']) != 0){
			$total = 0;
			foreach($_SESSION['cart'] as $row){
				$stmt = $conn->prepare("SELECT *, products.name AS prodname, category.name AS catname FROM products LEFT JOIN category ON category.id=products.category_id WHERE products.id=:id");
				$stmt->execute(['id'=>$row['productid']]);
				$product = $stmt->fetch();
				$image = (!empty($product['photo'])) ? 'images/'.$product['photo'] : 'images/noimage.jpg';
				$subtotal = $product['price']*$row['quantity'];
				$total += $subtotal;
				$output .= "
					<tr>
						<td><button type='button' data-id='".$row['productid']."' class='btn btn-sm btn-default text-danger cart_delete' title='Remove item'><i class='fa fa-trash-o'></i></button></td>
						<td><img src='".$image."' class='ako-cart-thumb' alt='".htmlspecialchars($product['name'])."'></td>
						<td><a href='product.php?product=".urlencode($product['slug'])."' style='color:var(--ako-ink); font-weight:600;'>".htmlspecialchars($product['name'])."</a></td>
						<td style='font-variant-numeric:tabular-nums;'>".akoimart_format_price($product['price'])."</td>
						<td>
							<div class='input-group input-group-sm'>
								<span class='input-group-btn'>
	            					<button type='button' id='minus' class='btn btn-default minus' data-id='".$row['productid']."'><i class='fa fa-minus'></i></button>
	            				</span>
	            				<input type='text' class='form-control text-center' value='".$row['quantity']."' id='qty_".$row['productid']."'>
					            <span class='input-group-btn'>
					                <button type='button' id='add' class='btn btn-default add' data-id='".$row['productid']."'><i class='fa fa-plus'></i></button>
					            </span>
							</div>
						</td>
						<td style='font-weight:700; font-variant-numeric:tabular-nums;'>".akoimart_format_price($subtotal)."</td>
					</tr>
				";
				
			}

			$output .= "
				<tr class='ako-cart-total-row'>
					<td colspan='5' align='right'><b>Total</b></td>
					<td style='font-variant-numeric:tabular-nums;'><b>".akoimart_format_price($total)."</b></td>
				</tr>
			";
		}

		else{
			$output .= "
				<tr>
					<td colspan='6' align='center' style='padding:30px 15px; color:var(--ako-muted);'>
						Your cart is empty. <a href='index.php' style='color:var(--ako-primary); font-weight:600;'>Browse products</a>
					</td>
				</tr>
			";
		}
		
	}

	$pdo->close();
	echo json_encode($output);

?>

