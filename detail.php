<?php 
	
	session_start();
	require "admin/includes/functions.php";
	require "admin/includes/db.php";

	$name = "";
	$desc = "";
	$category = "";
	$price = "";
	$id = "";
	
	if($_SERVER['REQUEST_METHOD'] == 'GET') {
		
		if(isset($_GET['fid']) && preg_replace("#[^0-9]#", "", $_GET['fid']) != "") {
			
			$fid = preg_replace("#[^0-9]#", "", $_GET['fid']);
			
			if($fid != "") {
				
				$get_detail = $db->query("SELECT * FROM food WHERE id='".$fid."' LIMIT 1");
				
				if($get_detail->num_rows) {
					
					while($row = $get_detail->fetch_assoc()) {
						
						$id = $row['id'];
						$name = $row['food_name'];
						$desc = $row['food_description'];
						$cat  = $row['food_category'];
						$price  = $row['food_price'];
						
					}
					
				}else{
					
					header("location: index.php");
					
				}
				
			}
			
		}else{
			
			header("location: index.php");
			
		}
		
	}elseif($_SERVER['REQUEST_METHOD'] == 'POST') {
		
		if(isset($_POST['submit'])) {
			
			$id = preg_replace("#[^0-9]#", "", $_POST['fid']);
			$qty = preg_replace("#[^0-9]#", "", $_POST['amount']);
			
			header("location: basket.php?fid=".$id."&qty=".$qty."");
			
		}
		
	}
	
?>

<!Doctype html>

<html lang="en">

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

<!--<div class="parallax" onclick="remove_class()">
	
	<div class="parallax_head">
		
		<h2>Meal</h2>
		<h3>Description</h3>
		
	</div>
	
</div>--><br/><br/><br/>

<div class="content remove_pad" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="fresh">Food Description</span></h2>
		
		<div class="parallax_content">
			
			<div class="detail_holder">
				
				<div class="detail_img">
				
					<img src="image/FoodPics/<?php echo $id;?>.jpg" width="100%" alt="no image found" />
					
				</div>
				
				<div class="detail_desc">
					
					<form class="" method="post" action="detail.php">
						
						<h3 class="desc_header"><?php echo $name; ?></h3>
						<p class="desc_detail"><?php echo $desc; ?> </p>
						<p><span class="bold_desc">Category:</span> <?php echo $cat; ?></p>
						<p><span class="bold_desc price">Price:</span> #<span id="price"><?php echo $price; ?></span></p>
						<div class="form_group">
							
							<p><span class="bold_desc">Quantity:</span></p>
							<p class="label_center"><label class="subtract" onclick="subtract_price();">-</label><input readonly type="text" id="amount" name="amount" value="1"><label class="add" onclick="sum_price();">+</label><p>
							
						</div>
						
						<p><span class="bold_desc">Total Price:</span> #<span id="total_price"><?php echo $price; ?></span></p>
						
						<div class="form_group">
							<input type="hidden" name="fid" value="<?php echo $id; ?>">
							<input type="submit" name="submit" class="submit add_order" value="Add to Order" />
							
						</div>
						
					</form>
					
				</div>
				
				<p class="clear"></p>
				
			</div>
			
		</div>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content">
		
		<div class="contact">
			
			<div class="left">
				
				<h3>LOCATION</h3>
				<p>PCTE, New Campus</p>
				<p>Punjab State</p>
				
			</div>
			
			<div class="left">
				
				<h3>CONTACT</h3>
				<p>9646612736, 8427045053</p>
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
			<p>&copy; <?php echo strftime("%Y", time()); ?> <span>Premium Food-Hub</span>. All Rights Reserved | Made with ❤️</p>
		</div>
		
	</div>
	
</div>
	
</body>

</html>

<script>
	
	function sum_price() {
		
		amount = $("#amount").val();
		toInt = parseInt(amount);
		toInt = toInt + 1;
		$("#amount").val(toInt);
		price = $("#price").html();
		total_price = price * toInt;
		$("#total_price").html(total_price);
		
	}
	
	function subtract_price() {
		
		amount = $("#amount").val();
		toInt = parseInt(amount);
		if(toInt == 1) {
			
			toInt = 1;
			
		}else{
			
			toInt = toInt - 1;
			
		}
		
		$("#amount").val(toInt);
		price = $("#price").html();
		total_price = price * toInt;
		$("#total_price").html(total_price);
		
	}
	
</script>