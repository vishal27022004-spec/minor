<?php 
	
	session_start();
	// require_once ज़्यादा सुरक्षित है
	require_once "admin/includes/functions.php";
	require_once "admin/includes/db.php";
	
	// error_reporting(0); // एरर्स को छिपाना अच्छी प्रैक्टिस नहीं है। इसे हटा दिया गया है।

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//       Section 1 (if user attempts to add something to the cart from the product page)
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (isset($_GET['fid']) && isset($_GET['qty'])) {
		$fid = (int)$_GET['fid']; // इसे integer में बदलें (सुरक्षा के लिए)
		$qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
		$wasFound = false;

		// If the cart session variable is not set or cart array is empty
		if (!isset($_SESSION["cart_array"]) || count($_SESSION["cart_array"]) < 1) { 
			// RUN IF THE CART IS EMPTY OR NOT SET
			// आधुनिक short array syntax का उपयोग करें []
			$_SESSION["cart_array"] = [0 => ["item_id" => $fid, "quantity" => $qty]];
		} else {
			
			$qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
			
			// RUN IF THE CART HAS AT LEAST ONE ITEM IN IT
			// *** मुख्य बदलाव: each() को हटा दिया गया है ***
			// PHP 8+ के लिए आधुनिक foreach लूप
			foreach ($_SESSION["cart_array"] as $index => $each_item) { 
				  if ($each_item['item_id'] == $fid) {
					  // वह आइटम कार्ट में पहले से है, इसलिए उसकी quantity बदलें
					  array_splice($_SESSION["cart_array"], $index, 1, [["item_id" => $fid, "quantity" => $each_item['quantity'] + $qty]]);
					  $wasFound = true;
					  break; // जब मिल गया, तो लूप रोक दें
				  }
			} // close foreach loop
			if ($wasFound == false) {
				// आधुनिक array_push
				$_SESSION["cart_array"][] = ["item_id" => $fid, "quantity" => $qty];
			}
		}
		header("location: basket.php"); 
		exit();
	}
	

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//       Section 2 (if user chooses to empty their shopping cart)
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (isset($_GET['cmd']) && $_GET['cmd'] == "emptycart") {
		unset($_SESSION["cart_array"]);
	}
	

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//       Section 4 (if user wants to remove an item from cart)
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (isset($_POST['index_to_remove']) && $_POST['index_to_remove'] != "") {
		// Access the array and run code to remove that array index
		$key_to_remove = (int)$_POST['index_to_remove']; // इसे integer मानें
		if (count($_SESSION["cart_array"]) <= 1) {
			unset($_SESSION["cart_array"]);
		} else {
			unset($_SESSION["cart_array"][$key_to_remove]); // बिना quotes के key का उपयोग करें
			// *** बग फ़िक्स: sort() की जगह array_values() का उपयोग करें ***
			// यह keys को (0, 1, 2...) री-इंडेक्स करेगा बिना आइटम्स का क्रम बदले
			$_SESSION["cart_array"] = array_values($_SESSION["cart_array"]);
		}
	}
	


	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//       Section 5  (render the cart for the user to view on the page)
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$cartOutput = "";
	$cartTotal = 0; // *** बग फ़िक्स: इसे "" की जगह 0 से शुरू करें ***
	$chkbtn = "";
	$empty_cart = "";
	$chkprice = "";
	$product_id_array = "";
	
	if (!isset($_SESSION["cart_array"]) || count($_SESSION["cart_array"]) < 1) {
		
		$cartOutput = "<div class='empty_state'><div class='empty_state_icon'>🛒</div><h3>Your Shopping Cart is Empty</h3><p>Looks like you haven't added any items yet. Browse our delicious menu and start adding items!</p><a href='menu.php' class='empty_state_button'>Browse Menu</a></div>";
		
	}else{
		
		$cartOutput = "<div class='single_order_head'>
				
							<h3>Food</h3>
							<h3>Price(N)</h3>
							<h3>Qty</h3>
							<h3>Total</h3>
							<h3>Remove</h3>
							
						</div>";
						
		
		$i = 0;
		
		// *** सुरक्षा फ़िक्स: SQL इंजेक्शन से बचने के लिए Prepared Statement तैयार करें ***
		// (यह माना जा रहा है कि $db एक mysqli ऑब्जेक्ट है)
		$stmt = $db->prepare("SELECT food_name, food_price FROM food WHERE id = ? LIMIT 1");

		foreach ($_SESSION["cart_array"] as $each_item) { 
			$item_id = $each_item['item_id'];
			
			// *** सुरक्षा फ़िक्स: Prepared Statement का उपयोग करें ***
			$stmt->bind_param("i", $item_id); // 'i' मतलब integer
			$stmt->execute();
			$sql = $stmt->get_result();

			// पुराने $sql->fetch_assoc() को लूप में डालने की ज़रूरत नहीं है क्योंकि हम LIMIT 1 का उपयोग कर रहे हैं
			$row = $sql->fetch_assoc();
			if ($row) {
				$foodName = $row['food_name'];
				$price = $row['food_price'];
			} else {
				// अगर किसी वजह से आइटम DB में नहीं मिलता
				$foodName = "Item not found";
				$price = 0;
			}
			
			$pricetotal = $price * $each_item['quantity'];
			$cartTotal = $pricetotal + $cartTotal;
			
			// Dynamic Checkout Btn Assembly
			$x = $i + 1;
			
			$empty_cart = '<div class="empty_cart">
				
								<a href="basket.php?cmd=emptycart">Empty Basket</a>
								
							</div>';
			
			$chkbtn = '<div class="checkout">
				
							<a href="#" onclick="show_overlay(); return false">Checkout</a>
							
						</div>';
			
			// Create the product array variable
			$product_id_array .= "$foodName-".$each_item['quantity'].", "; 
			
			$cartOutput .= '<form style="display: inline; padding: 0; margin: 0;" action="basket.php" method="post">
			
				<div class="single_order">
					
					<p>' . $foodName . '</p>
					<p>' . $price . '</p>
					<p><select name="quantity" id="'.$item_id.'" onChange="update_qty(\''.$item_id.'\', \''.$cartTotal.'\', \''.$pricetotal.'\')"> 
						'.render_options($each_item['quantity'], $item_id).'
					</select></p>
					<p id="ajax_qty_'.$item_id.'">'.$pricetotal.'</p>
					<p><input name="deleteBtn' . $item_id . '" class="remove" onclick="return verify_choice();" type="submit" value="x" /><input name="index_to_remove" type="hidden" value="' . $i . '" /></p>
					
				</div>
			
			</form>';
			
			$chkprice .= '<input type="hidden" id="chkprice" name="chkprice" value="'.$cartTotal.'" />';
			
				
			$i++; 
		}
		
		// स्टेटमेंट को बंद करें
		$stmt->close();

		// आखिर में लगी फालतू कॉमा और स्पेस को हटा दें
		$product_id_array = rtrim($product_id_array, ", "); 
		$chkfood = '<input type="hidden" id="chkfood" name="chkfood" value="'.$product_id_array.'" />';

		$cartTotal = '<p class="p_total"><span>Basket Total</span> : #<span id="cart-total">'.$cartTotal.'</span></p>';
		
	}
	
?>

<!DOCTYPE html> <html lang="en">

<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<meta name="description" content="" />

<meta name="keywords" content="" />

<head>
	
<title>MFORS</title>

<link rel="stylesheet" href="css/main.css" />

<script src="js/jquery.min.js" ></script>

<script src="js/myscript.js"></script>

</head>

<body>
	
<?php require "includes/header.php"; ?>

<div class="parallax_basket" onclick="remove_class()">
	
	<div class="parallax_head_basket">
		
		<h2>Your</h2>
		<h3>Basket</h3>
		
	</div>
	
</div>

<div class="content remove_pad" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="cart">Food Basket</span></h2>
		
		<div class="order_holder">
			
			<?php echo $cartOutput; ?>
			
		</div>
		
		<?php echo $cartTotal; ?>
		
		<div class="checkout_section">
			
			<?php echo $empty_cart; ?>
			
			<?php echo $chkbtn; ?>
			
		</div>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content">
		
		<div class="contact">
			
			
			<div class="left">
				
				<h3>LOCATION</h3>
				<p> PCTE, New Campus</p>
				<p>Punjab State</p>
				
			</div>
			
			<div class="left">
				
				<h3>CONTACT</h3>
				<p>9646612763, 8427045053</p>
				<p>ne@gmail.com</p>
				
			</div>
			<p class="left"></p>
			
			<div class="icon_holder">
				
				<a href="#"><img src="image/icons/Facebook.png" alt="image/icons/Facebook.png" /></a>
				<a href="#"><img src="image/icons/Google+.png" alt="image/icons/Google+.png"  /></a>
				<a href="#"><img src="image/icons/Twitter.png" alt="image/icons/Twitter.png"  /></a>
				
			</div>
			
		</div>
		
	</div>
	
</div>

<div class="footer_parallax" onclick="remove_class()">
	
	<div class="on_footer_parallax">
		
		<div class="footer_content">
			
			<div class="footer_column">
				<h3>Quick Links</h3>
				<ul>
					<li><a href="index.php">Home</a></li>
					<li><a href="menu.php">Menu</a></li>
					<li><a href="reservation.php">Reservation</a></li>
					<li><a href="gallery.php">Gallery</a></li>
					<li><a href="basket.php">Order</a></li>
				</ul>
			</div>
			
			<div class="footer_column">
				<h3>Contact Us</h3>
				<ul>
					<li>📍 PCTE, New Campus</li>
					<li>Punjab State, India</li>
					<li>📞 9646612763, 8427045053</li>
					<li>✉️ ne@gmail.com</li>
				</ul>
			</div>
			
			<div class="footer_column">
				<h3>Follow Us</h3>
				<div class="footer_social">
					<a href="#"><img src="image/icons/Facebook.png" alt="Facebook" /></a>
					<a href="#"><img src="image/icons/Google+.png" alt="Google+" /></a>
					<a href="#"><img src="image/icons/Twitter.png" alt="Twitter" /></a>
					<a href="https://www.instagram.com/quickbites_06?igsh=MWE3ODFrZ2h3ZXZ3aQ==" target="_blank" class="instagram-icon" title="Instagram">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
							<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
						</svg>
					</a>
				</div>
				<p class="footer_hours">🕐 Open: 9:00 AM - 11:00 PM</p>
			</div>
			
		</div>
		
		<div class="footer_bottom">
			<p>&copy; <?php echo date("Y"); ?> <span>Premium Food-Hub</span>. All Rights Reserved | Made with ❤️</p>
		</div>
		
	</div>
	
</div>

<div class="overlay" id="overlay" onclick="hide_overlay()"></div>
	
	<div class="info_holder">
		
		<p class="close_p"><span class="close_sp" onclick="hide_overlay()"></span></p>
		
		<h2><span class="tag">Complete Your Order</span></h2>
		
		<form method="post" action="" onSubmit="validate_input(); return false">
			
			<div class="form_group">
					 
				<div class="form_group">
					
					<label>Name</label>
					<input type="text" id="name" name="name" placeholder="Enter your full name" required>
					
				</div>
				
				<div class="form_group">
					
					<label>Address</label>
					<input type="text" id="addr"  name="addr" placeholder="Enter your address" required>
					
				</div>
				
				<div class="form_group">
					
					<label>Email</label>
					<input type="Email" id="email" name="email" placeholder="Enter your email" required>
					
				</div>
				
				<div class="form_group">
					
					<label>Phone Number</label>
					<input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>
					
					<?php echo $chkfood; ?>
					
					<?php echo $chkprice; ?>
					
				</div>
				
				<div class="form_group">
					
					<input type="submit" class="submit" value="PLACE ORDER" />
					
				</div>
				
			</div>
			
		</form>
		
	</div>

</body>

</html>