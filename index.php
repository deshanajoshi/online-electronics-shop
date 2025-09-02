<?php
include 'db.php';
session_start();
$searchResults = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM product WHERE product_name LIKE '%$search%'";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $searchResults[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		
		<title>fforever electronics</title>

		<!-- Google font -->
		<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

		<!-- Bootstrap -->
		<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

		<!-- Slick -->
		<link type="text/css" rel="stylesheet" href="css/slick.css"/>
		<link type="text/css" rel="stylesheet" href="css/slick-theme.css"/>

		<!-- nouislider -->
		<link type="text/css" rel="stylesheet" href="css/nouislider.min.css"/>

		<!-- Font Awesome Icon -->
		<link rel="stylesheet" href="css/font-awesome.min.css">

		<!-- Custom stlylesheet -->
		<link type="text/css" rel="stylesheet" href="css/style.css"/>
<!--login-->		
<?php


if (!isset($_SESSION['user'])) {
    
    header("Location: login.php");
    exit();
}
?>

	<!--/login-->	
    </head>
	<body>



		
			<!-- HEADER -->
		<header >
			<!-- MAIN HEADER -->
			<div id="header">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<!-- LOGO -->
						<div class="col-md-3">
							<div class="header-logo">
								<a href="#" class="logo">
									<img src="./uploads/flogo1.png" alt="">
								</a>
							</div>
						</div>
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
						<div class="col-md-4">
							<div class="header-search">
								<form method="GET" action="index.php">
								<select class="input-select">
										<option value="0">All Categories</option>
										<option value="1">Asus</option>
										<option value="2">Dell</option>
										<option value="4">HP</option>
										<option value="3">Micros.Surface</option>
										
									</select>
									<input class="input" name="search" placeholder="Search here">
									<button class="search-btn" style="background-color: 087c95;">Search</button>
								</form>
							</div>
						</div>
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-5 clearfix" style="background-color: 087c95;">
							<div class="header-ctn">
								<!-- Wishlist -->
								<div >
									<a href="wishlist.php">
										<i class="fa fa-heart-o"></i>
										<span>Your Wishlist</span>
										
									</a>
								</div>
								<!-- /Wishlist -->

								<!-- Cart -->
								<div class="dropdown">
									<a href="cart.php" >
										<i class="fa fa-shopping-cart"></i>
										<span>Your Cart</span>
										
									</a>
									
								</div>
								<!-- /Cart -->
								
								<!--admin -->
								<div >
								<?php if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == 1): ?>
									<a href="./admin_panel/index.php">
									<i class="fa fa-user" aria-hidden="true"></i>
										<span>Admin</span>
									</a><?php elseif (isset($_SESSION['user'])): ?>
   									 <a href="#" onclick="alert('You are not admin'); return false;">
      							  <i class="fa fa-user" aria-hidden="true"></i>
       									 <span>Admin</span>
   									 </a>
								<?php else: ?>
 									   <a href="login.php">
       									 <i class="fa fa-user" aria-hidden="true"></i>
       										 <span>Login</span>
   										 </a>
								<?php endif; ?>
								</div>
								<!-- /admin -->
								 <!--login -->
								<div >
									<a href="logout.php">
									<i class="fa fa-sign-out" aria-hidden="true"></i>
										<span>Logout</span>
										
									</a>
								</div>
								<!-- /login -->

								<!-- Menu Toogle -->
								<div class="menu-toggle">
									<a href="#">
										<i class="fa fa-bars"></i>
										<span>Menu</span>
									</a>
								</div>
								<!-- /Menu Toogle -->
							</div>
						</div>
						<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		<nav id="navigation">
			<!-- container -->
			<div class="container">
				<!-- responsive-nav -->
				<div id="responsive-nav">
					<!-- NAV -->
					<ul class="main-nav nav navbar-nav">
						<li class="active"><a href="index.php">Home</a></li>
						
						<li><a href="laptop.php">Laptops</a></li>
						
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->
		 
<!--search code--><?php if (!empty($searchResults)): ?>
    <div class="container">
        <h3>Search Results:</h3>
        <div class="row">
            <?php foreach ($searchResults as $product): ?>
                <div class="col-md-4">
                    <div class="product">
                        <h4><?= $product['product_name'] ?></h4>
                        <p>Price: ₹<?= number_format($product['price']) ?></p>
                        <img src="<?= $product['product_image'] ?>" alt="<?= $product['product_name'] ?>" style="max-width:100%; height:auto;">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
<!--/search code-->
<br/>
		<div class="hotdeal">
			<a href="Laptop.php"><img src="uploads/hotdealLaptops.png" ></a>
			</div>
		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./uploads/m1.jpg" alt="">
							</div>
							<div class="shop-body">
								<h3>Microsoft Surface<br>Collection</h3>
								<a href="collection.php?category_id=4" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->


					<!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./uploads/d1.jpg" alt="">
							</div>
							<div class="shop-body">
								<h3>Dell laptop<br>Collection</h3>
								<a href="collection.php?category_id=2" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->

					 <!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./uploads/a1.jpg" alt="">
							</div>
							<div class="shop-body">
								<h3>Asus laptop<br>Collection</h3>
								<a href="collection.php?category_id=1" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
		
		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- section title -->
					<div class="col-md-12">
						<div class="section-title">
							<h3 class="title" id="latestdeals">Latest deals</h3>
							
						</div>
					</div>
					<!-- /section title -->

					<!-- Products tab & slick -->
					<div class="col-md-12">
						<div class="row">
							<div class="products-tabs">
								<!-- tab -->
								<div id="tab2" class="tab-pane fade in active">
									<div class="products-slick" data-nav="#slick-nav-2">
										
									<?php
						require 'db.php';

						
$sql = "SELECT product.*, category.category_name AS category_name 
FROM product 
JOIN category ON product.category_id = category.category_id";

$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result)) {
?>
<!-- product -->
<div class="product">
<a href="product_detail.php?id=<?= $row['product_id'] ?>">
<div class="product-img">
	<img src="<?= $row['product_image']; ?>" alt="">  
</div>
<div class="product-body">
	<p class="product-category"><?= $row['category_name']; ?></p>
	<h3 class="product-name"><?= $row['product_name']; ?></h3>
	<h4 class="product-price">&#8377;<?= number_format($row['price']); ?></h4>
	
	<div class="product-btns">
		
		<button class="add-to-wishlist"><a href="addToWishlist.php?product_id=<?= $row['product_id'] ?>"
		style="text-decoration: none;">
				<i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span>
				</a></button>
	</div>
</div>

<!-- Add to Cart Button -->
<div class="add-to-cart">
<a href="addToCart.php?product_id=<?php echo $row['product_id']; ?>" 
   style="text-decoration: none; color: white;">
   <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
</a>
	</button>
</div>
</a>
</div>
<!-- /product -->
<?php } ?>
										
			</div>
		<div id="slick-nav-2" class="products-slick-nav"></div>
	</div>
		<!-- /tab -->
							</div>
						</div>
					</div>
					<!-- /Products tab & slick -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
		 

		<!-- FOOTER -->
		<footer id="footer">
			<!-- top footer -->
			<div class="section">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">About Us</h3>

								<ul class="footer-links">
									<li><a href="#"><i class="fa fa-map-marker"></i>1,siddhraj jaysingh Road</a></li>
									<li><a href="#"><i class="fa fa-phone"></i>+91-1122334455</a></li>
									<li><a href="#"><i class="fa fa-envelope-o"></i>www.fforeverelectronics.com</a></li>

									<p>Have something to say? <a href="feedback.php"style="color: white;">Leave feedback here</a>.</p>

								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Categories</h3>
								<ul class="footer-links">
									<li><a href="#latestdeals">Hot deals</a></li>
									<li><a href="laptop.php">Laptops</a></li>
								
										<li>Asus</li>
										<li>Dell</li>
										<li>HP</li>
										<li>Microsof Surface</li>
								</ul>
							</div>
						</div>

						<div class="clearfix visible-xs"></div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Information</h3>
								<ul class="footer-links">
									<li><a href="#">Return services not provide</a></li>
									
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Service</h3>
								<ul class="footer-links">
									
									<li><a href="cart.php">View Cart</a></li>
									<li><a href="wishlist.php">Wishlist</a></li>
									<li><a href="#">Track My Order</a></li>
									<li><a href="#">Help</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /top footer -->

		</footer>
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script src="js/jquery.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/slick.min.js"></script>
		<script src="js/nouislider.min.js"></script>
		<script src="js/jquery.zoom.min.js"></script>
		<script src="js/main.js"></script>
		<!-- feedback-->
<?php if (isset($_GET['feedback']) && $_GET['feedback'] == 'success') : ?>
<script>
    alert("Thank you for your feedback!");
</script>
<?php endif; ?>

	</body>
</html>
