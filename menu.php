<?php 
	
	session_start();
	require "admin/includes/functions.php";
	require "admin/includes/db.php";
	
	$bfast = "";
	$lunch = "";
	$dinner = "";
	$special = "";
	
	$get_recent = $db->query("SELECT * FROM food");
	
	if($get_recent->num_rows) {
		
		while($row = $get_recent->fetch_assoc()) {
			
			if($row['food_category'] == "breakfast") {
				
				$bfast .= "<div class='parallax_item'>
				
							<a href='detail.php?fid=".$row['id']."'><img src='image/FoodPics/".$row['id'].".jpg' width='80px' height='80px' /> 
							<div class='detail'>
								
								<h4>".$row['food_name']."</h4>
								<p class='desc'>".substr($row['food_description'], 0, 33)."...</p>
								<p class='price'>#".$row['food_price']."</p>
								
							</div>
							<p class='clear'></p>
							</a>
							
						</div>";
				
			}elseif($row['food_category'] == "lunch") {
				
				$lunch .=	"<div class='parallax_item'>
				
							<a href='detail.php?fid=".$row['id']."'><img src='image/FoodPics/".$row['id'].".jpg' width='80px' height='80px' /> 
							<div class='detail'>
								
								<h4>".$row['food_name']."</h4>
								<p class='desc'>".substr($row['food_description'], 0, 33)."...</p>
								<p class='price'>#".$row['food_price']."</p>
								
							</div>
							<p class='clear'></p>
							</a>
							
						</div>";
				
			}elseif($row['food_category'] == "dinner") {
				
				$dinner .= "<div class='parallax_item'>
				
							<a href='detail.php?fid=".$row['id']."'><img src='image/FoodPics/".$row['id'].".jpg' width='80px' height='80px' /> 
							<div class='detail'>
								
								<h4>".$row['food_name']."</h4>
								<p class='desc'>".substr($row['food_description'], 0, 33)."...</p>
								<p class='price'>#".$row['food_price']."</p>
								
							</div>
							<p class='clear'></p>
							</a>
							
						</div>";
				
			}elseif($row['food_category'] == "special") {
				
				$special .= "<div class='parallax_item'>
				
							<a href='detail.php?fid=".$row['id']."'><img src='image/FoodPics/".$row['id'].".jpg' width='80px' height='80px' /> 
							<div class='detail'>
								
								<h4>".$row['food_name']."</h4>
								<p class='desc'>".substr($row['food_description'], 0, 33)."...</p>
								<p class='price'>#".$row['food_price']."</p>
								
							</div>
							<p class='clear'></p>
							</a>
							
						</div>";
				
			}
			
		}
		
	}else{
		
		
		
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

<div class="parallax" onclick="remove_class()">
	
	<div class="parallax_head">
		
		<h2>Discover</h2>
		<h3>FOOD MENU</h3>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="fresh">BreakFast Menu</span></h2>
		
		<div class="parallax_content">
			
			<?php echo ($bfast == "") ? "<div class='empty_state'><div class='empty_state_icon'>🍽️</div><h3>No Breakfast Items Available</h3><p>We're currently updating our breakfast menu. Check back soon!</p><a href='menu.php' class='empty_state_button'>View Other Categories</a></div>" : $bfast; ?>
			
			<p class="clear"></p>
			
		</div>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="fresh">Lunch Menu</span></h2>
		
		<div class="parallax_content">
			
			<?php echo ($lunch == "") ? "<div class='empty_state'><div class='empty_state_icon'>🍽️</div><h3>No Lunch Items Available</h3><p>We're currently updating our lunch menu. Check back soon!</p><a href='menu.php' class='empty_state_button'>View Other Categories</a></div>" : $lunch; ?>
			
			<p class="clear"></p>
			
		</div>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="fresh">Dinner Menu</span></h2>
		
		<div class="parallax_content">
			
			<?php echo ($dinner == "") ? "<div class='empty_state'><div class='empty_state_icon'>🍽️</div><h3>No Dinner Items Available</h3><p>We're currently updating our dinner menu. Check back soon!</p><a href='menu.php' class='empty_state_button'>View Other Categories</a></div>" : $dinner; ?>
			
			<p class="clear"></p>
			
		</div>
		
	</div>
	
</div>

<div class="content" onclick="remove_class()">
	
	<div class="inner_content on_parallax">
		
		<h2><span class="fresh">Special Menu</span></h2>
		
		<div class="parallax_content">
			
			<?php echo ($special == "") ? "<div class='empty_state'><div class='empty_state_icon'>🍽️</div><h3>No Special Items Available</h3><p>We're currently updating our special menu. Check back soon!</p><a href='menu.php' class='empty_state_button'>View Other Categories</a></div>" : $special; ?>
			
			<p class="clear"></p>
			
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