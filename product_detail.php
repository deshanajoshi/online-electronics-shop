<?php
include 'db.php'; 

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $query = "SELECT * FROM product WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        echo "Product not found.";
        exit;
    }
} else {
    echo "No product ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $product['product_name'] ?> - Product Detail</title>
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
session_start();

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
                <div class="col-md-5">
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
                <div class="col-md-4 clearfix" style="background-color: 087c95;">
                    <div class="header-ctn">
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
                <p>Price: ₹<?= $product['price'] ?></p>
                <img src="<?= $product['product_image'] ?>" alt="<?= $product['product_name'] ?>" style="max-width:100%; height:auto;">
            </div>
        </div>
    <?php endforeach; ?>
</div>
</div>
<?php endif; ?>
<!--/search code-->
<table><tr><td>
<div class="product-image"style="margin-left: 40px; flex: 2;">
<img src="<?= $product['product_image'] ?>" alt="<?= $product['product_name'] ?>" width="300">
    </div></td><td>
    <div class="product-details">
        <h1 style="font-size: 28px;"><?= $product['product_name'] ?></h1>
        <h2 style="color: #2c3e50;">Price: ₹<?= number_format($product['price']) ?></h2>
        
        <h3><strong>Description:</strong></h3>
        <p style="margin-bottom: 20px;"> <?= $product['product_desc'] ?></p>
    </td></tr><tr><td>
        <div class="quantity-selector"style="display: flex; align-items: center;">
            
            <div class="product-btns"><a href="addToWishlist.php?product_id=<?= $product['product_id'] ?>">
		<button class="add-to-wishlist"style="background-color: #3498db; color: white; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer;"><i class="fa fa-heart-o"></i><span class="tooltipp">add to wishlist</span></button>
	</a></div>
	
	<div class="add-to-cart"><a href="addToCart.php?product_id=<?= $product['product_id'] ?>">
			<button class="add-to-cart-btn"style="background-color: #3498db; color: white; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer;"><i class="fa fa-shopping-cart"></i> add to cart</button>
    </a></div> </div></td></tr></table>
    </div>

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
