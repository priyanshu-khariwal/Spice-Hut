<?php
session_start();
include("connect.php");

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MY restaurant</title>
   <link rel="shortcut icon" type="image/x-icon" href="favicon.ico" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
	</script>
	<link rel="stylesheet" type="text/css" href="assest/css/style1.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Grey+Qo&display=swap" rel="stylesheet">

	 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sevillana&display=swap" rel="stylesheet">

</head>
<body>
	<div class="header">
		<nav class="navbar navbar-expand-sm  navbar-dark">
			<div class="container-fluid">
				<a href="#" class="navbar-brand">
					<video  class="logo" loop autoplay muted>
						<source src="assest/images/Logo.mp4" type="video/mp4">
						</video>			
					</a>

					<button type="button" class="navbar-toggler" data-bs-target="#menu" data-bs-toggle="collapse">
						<span class="navbar-toggler-icon"></span>	
					</button>

					<div class=" collapse navbar-collapse" id="menu">
						<ul class="navbar-nav">
							<li class="nav-item ">
								<a href="#" class="nav-link menu mt-2">Home</a>
							</li>
							<li class="nav-item">
								<a href="about us.html" class="nav-link menu mt-2">About us</a>
							</li>
							<li class="nav-item ">
								<a href="Gallery.html" class="nav-link menu mt-2">Gallery</a>

							</li>
							<li class="nav-item">
								<a href="Location.html" class="nav-link menu mt-2">Location</a>
							</li>
							<li class="nav-item">
								<a href="contactus.html" class="nav-link menu mt-2">Contact us</a>
							</li>
							<li class="nav-item ">
								<a href="menu.html" class="nav-link menu mt-2">Menu</a>

							</li>
							<li class="nav-item">
								<a href="login.php" class="btn btn-danger reg">Sign in / Sign up</a>
							</li>
						</ul>
					</div>
				</div>  
			</nav>
			<div class="left">
				<h3>Order your favourite<br> Food any time</h3>
				<p>Hey, our delicious food is waiting for you ,</p>
				<p>We are near to you with our fresh food items</p>
			</div>

			<a href="menu.html" class=" mt-5  btn btn-danger " style="margin-left: 150px; padding: 10px; font-size: 20px;">Explore food<i class="fa fa-arrow-right"></i></a>
      </div>
			<div class="about-text">
				<div class="heading">
					<h3>About us</h3>
				</div>

				<div class="title">
					<h3>Welcome to 'SPICE HUT'</h3>
					<p class="description"> At spice hut, we believe that dining is more than just a meal—it's an experience. Nestled in the heart of delhi, our restaurant is dedicated to bringing you the finest  Italian, Mexican, farm-to-table dishes crafted with passion and precision.</p>

					<h4>Our Story  </h4>
					<p class="description">Our journey began in 1879, when john, a passionate chef with a vision, decided to turn a lifelong dream into reality. Inspired by  traditional recipes, family heritage, a memorable travel experience, we set out to create a place where guests could savor  authentic flavors, innovative dishes, locally-sourced ingredients.</p>


				</div>
			</div>

			<div class="gallery-image">

				<div class="title-text">
					<h4>Our favourites</h4>
				</div>

				<div class="gallery">
					<img src="assest/images/burger.webp" width="100%" height="300px">
					<div class="text"><h3>Classic Burger:</h3><br><p> A juicy, flame-grilled Angus beef patty topped with melted cheddar, crisp lettuce, ripe tomato, dill pickles, and our special sauce, all nestled in a toasted brioche bun.</p>
					</div>
				</div>

				<div class="gallery">
					<img src="assest/images/samosa.jpeg" width="100%" height="300px">
					<div class="text"><h3>Crispy Samosa:</h3><br> <p> A golden, flaky pastry filled with a savory blend of spiced potatoes, peas, and aromatic herbs. Perfectly crispy on the outside and deliciously flavorful on the inside.</p>
					</div>
				</div> 
				<div class="gallery">
					<img src="assest/images/paneer.jpg" width="100%" height="300">
					<div class="text"><h3>Kadai Paneer:</h3><br>
						<p> Cubes of tender paneer simmered in a rich, spiced tomato and bell pepper gravy, enhanced with aromatic herbs and fresh coriander. A flavorful and vibrant dish that pairs perfectly with naan or rice.
						</p>
					</div>
				</div> 
				<div class="gallery">
					<img src="assest/images/sev1.webp" width="100%" height="300" >
					<div class="text"><h3>Sev Tamatar:</h3><br> <p>A tangy and spiced tomato curry topped with crispy sev (fried gram flour noodles), offering a delightful contrast of textures and flavors. A unique and satisfying dish with a burst of flavor in every bite.</p>
					</div>
				</div>
				<div class="exp">
					<a href="menu.html" class="mt-5 btn btn-danger" style="padding: 10px; font-size: 20px;margin-bottom:45px ;">Explore More <i class="fa fa-arrow-right"></i></a>
				</div>
			</div>

			<footer>
				<div class="row"> 
					<div class="col">
						<video  class="Logo" loop autoplay muted>
							<source src="assest/images/Logo.mp4" type="video/mp4">
							</video>
						</div>

						<div class="col">
							<h3>Contact Us</h3>
							<p><i class="material-icons">&#xe0be;</i>spicehut123@gmail.com</p>
							<p><i class="material-icons">&#xe0cd;</i>+91 2435587906</p>
							<p><i class="material-icons">&#xe0c8;</i>Sector 39,Rama vihar,delhi</p>
						</div>

						<div class="col">
							<h3> Links</h3>
							<ul>
								<li><a href="index1.html">Home</a></li>
								<li><a href="about us.html">About us</a></li>     
								<li><a href="#">Location</a></li>     
								<li><a href="contactus.html">contact us</a></li>     
								<li><a href="menu.html">menu</a></li>     
							</ul>
						</div>
						<div class="col">
							<h3>Follow us</h3>

							 <a href="https://www.facebook.com/" target="_blank"><i class="  fa fa-facebook-square" style="color: blue;"></i> </a>
              <a href="https://www.instagram.com/" target="_blank"><i class="   fa fa-instagram" style="color: darkred;"></i></a>
              <a href="https://x.com/" target="_blank"><i class="   fa fa-twitter" style="color: blue;"></i></a>  
              <a href="https://in.linkedin.com/" target="_blank"><i class="   fa fa-linkedin-square" style="color: blue;"></i></a> 
              <a href="https://web.whatsapp.com/" target="_blank"><i class="  fa fa-whatsapp" style="color: green;"></i></a>
						</div>	
					</div>	
					<hr>
					<p class="copyright">Spice Hut @2024-All Rights Reserved</p> 
				</footer>


			</body> 
			</html>