<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="<?php echo esc_attr($viewport_content); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<!-- TOP DEAL BAR -->
	<div class="nav-top-promo">
		<div class="container-fluid no-padding-x d-flex align-items-center justify-content-between">
			<div class="left hnt-py-12 px-5">🌟 OUR BEST DEAL EVER 🌟</div>
			<div class="right hnt-py-12  text-center flex-grow-1 fw-bold">Up to $400 off Gardyns with code <span class="text-danger">CYBER</span></div>
		</div>
	</div>
	<div class="container my-3">
		<nav class="navbar navbar-expand-lg main-navbar">
			<div class="container-fluid p-0">
				<!-- Logo -->
				<a class="navbar-brand" href="#">
					<img src="https://gardyn.com/cdn/shop/files/Gardyn_Logo_WhiteBackground_414x.png" alt="Gardyn">
				</a>
				<!-- Mobile Toggle -->
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
					<span class="navbar-toggler-icon"></span>
				</button>
				<!-- Menu -->
				<div class="collapse navbar-collapse" id="mainNav">
					<ul class="navbar-nav mx-auto gap-lg-4">
						<!-- Shop All Dropdown -->
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
								Shop All
							</a>

							<div class="dropdown-menu p-4">
								<div class="row g-4">

									<!-- Devices -->
									<div class="col-md-4">
										<div class="dropdown-title">GARDYN DEVICES</div>
										<a href="#" class="dropdown-item">Gardyn Studio</a>
										<a href="#" class="dropdown-item">Gardyn Home</a>
										<a href="#" class="dropdown-item">Compare Gardyns</a>
										<a href="#" class="dropdown-item">Membership</a>
									</div>

									<!-- Accessories -->
									<div class="col-md-4">
										<div class="dropdown-title">ACCESSORIES</div>
										<a href="#" class="dropdown-item">Shop All</a>
										<a href="#" class="dropdown-item">Nursery</a>
										<a href="#" class="dropdown-item">Harvest Kit</a>
										<a href="#" class="dropdown-item">Gift Cards</a>
									</div>

									<!-- Promo -->
									<div class="col-md-4">
										<div class="promo-card">
											<img src="https://upload.wikimedia.org/wikipedia/commons/2/29/PerfectStrawberry.jpg" alt="">
											<h6 class="mt-2 fw-bold">Strawberries</h6>
											<small class="text-success">Back in stock!</small>
										</div>
									</div>

								</div>
							</div>
						</li>

						<li class="nav-item">
							<a class="nav-link" href="#">Plants</a>
						</li>

						<li class="nav-item">
							<a class="nav-link" href="#">How It Works</a>
						</li>

						<li class="nav-item">
							<a class="nav-link dropdown-toggle" href="#">About</a>
						</li>

						<li class="nav-item">
							<a class="nav-link text-danger" href="#">Sale</a>
						</li>
					</ul>

					<!-- CTA Button -->
					<button class="btn btn-shop ms-lg-3">Shop</button>
				</div>
			</div>
		</nav>
	</div>