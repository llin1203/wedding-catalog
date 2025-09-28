<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $item->name; ?> - Wedding Organizer - JeWePe 5</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
	<style>
		.hero-section {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 60px 0;
		}

		.product-image {
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
			transition: transform 0.3s ease;
		}

		.product-image:hover {
			transform: scale(1.02);
		}

		.price-highlight {
			background: linear-gradient(45deg, #ff6b6b, #ee5a24);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
			font-size: 2.5rem;
			font-weight: bold;
		}

		.feature-badge {
			background: rgba(0, 123, 255, 0.1);
			color: #007bff;
			border: 1px solid rgba(0, 123, 255, 0.2);
		}

		.footer {
			background: #343a40;
			color: white;
			padding: 40px 0;
			margin-top: 80px;
		}

		.social-links a {
			color: white;
			margin: 0 10px;
			font-size: 24px;
			transition: color 0.3s ease;
		}

		.social-links a:hover {
			color: #007bff;
		}
	</style>
</head>

<body>
	<!-- Header -->
	<header>
		<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
			<div class="container">
				<a class="navbar-brand d-flex align-items-center" href="<?php echo site_url('catalog'); ?>">
					<span class="fw-bold">Wedding Organizer - JeWePe 5</span>
				</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarNav">
					<ul class="navbar-nav ms-auto">
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('catalog'); ?>">
								<i class="bi bi-house-door me-1"></i>Home
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('catalog#gallery'); ?>">
								<i class="bi bi-images me-1"></i>Gallery
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="https://wa.me/6287869346769" target="_blank">
								<i class="bi bi-whatsapp me-1"></i>Contact
							</a>
						</li>
					</ul>
				</div>
			</div>
		</nav>

		<!-- Hero Section -->
		<section class="hero-section">
			<div class="container">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?php echo site_url('catalog'); ?>"
								class="text-white text-decoration-none">Home</a></li>
						<li class="breadcrumb-item active text-white" aria-current="page"><?php echo $item->name; ?>
						</li>
					</ol>
				</nav>
				<h1 class="display-5 fw-bold"><?php echo $item->name; ?></h1>
				<p class="lead">Beautiful wedding item perfect for your special day</p>
			</div>
		</section>
	</header>

	<!-- Main Content -->
	<main class="container my-5">
		<div class="row">
			<div class="col-lg-6 mb-4">
				<div class="text-center">
					<?php if ($item->image) : ?>
						<img src="<?php echo base_url('uploads/'.$item->image); ?>" class="img-fluid product-image"
							alt="<?php echo $item->name; ?>">
					<?php else : ?>
						<div class="bg-light d-flex align-items-center justify-content-center product-image"
							style="height: 400px;">
							<i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="col-lg-6">
				<div class="card border-0 shadow-sm">
					<div class="card-body p-4">
						<h1 class="card-title fw-bold mb-3"><?php echo $item->name; ?></h1>

						<div class="mb-4">
							<span class="price-highlight">Rp.<?php echo number_format($item->price, 2); ?></span>
						</div>

						<div class="mb-4">
							<h5 class="fw-bold mb-3">Description</h5>
							<p class="lead text-muted"><?php echo $item->description; ?></p>
						</div>

						<div class="row mb-4">
							<div class="col-sm-6 mb-3">
								<div class="text-center p-3 bg-light rounded">
									<i class="bi bi-calendar-check text-primary display-6 mb-2"></i>
									<h6 class="fw-bold">Book Your Date</h6>
									<small class="text-muted">Choose your preferred date</small>
								</div>
							</div>
							<div class="col-sm-6 mb-3">
								<div class="text-center p-3 bg-light rounded">
									<i class="bi bi-whatsapp text-success display-6 mb-2"></i>
									<h6 class="fw-bold">WhatsApp Order</h6>
									<small class="text-muted">Instant confirmation</small>
								</div>
							</div>
						</div>

						<div class="d-grid gap-2">
							<a href="<?php echo site_url('catalog/order/'.$item->id); ?>"
								class="btn btn-success btn-lg">
								<i class="bi bi-calendar-plus me-2"></i>Book This Item
							</a>
							<a href="<?php echo site_url('catalog'); ?>" class="btn btn-outline-primary">
								<i class="bi bi-arrow-left me-2"></i>Back to Gallery
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Related Items Section -->
		<div class="row mt-5">
			<div class="col-12">
				<h3 class="text-center mb-4">More Beautiful Items</h3>
				<div class="text-center">
					<a href="<?php echo site_url('catalog'); ?>" class="btn btn-primary btn-lg">
						<i class="bi bi-images me-2"></i>View All Items
					</a>
				</div>
			</div>
		</div>
	</main>

	<!-- Footer -->
	<footer class="footer">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 mb-4">
					<h5 class="fw-bold mb-3">
						Wedding Catalog
					</h5>
					<p class="mb-3">Your trusted partner for beautiful wedding items and memorable celebrations.</p>
					<div class="social-links">
						<a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
						<a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
						<a href="#" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
						<a href="#" title="Email"><i class="bi bi-envelope"></i></a>
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<h5 class="fw-bold mb-3">Quick Links</h5>
					<ul class="list-unstyled">
						<li class="mb-2"><a href="<?php echo site_url('catalog'); ?>"
								class="text-white text-decoration-none">Home</a></li>
						<li class="mb-2"><a href="<?php echo site_url('catalog#gallery'); ?>"
								class="text-white text-decoration-none">Gallery</a></li>
						<li class="mb-2"><a href="https://wa.me/6287869346769" target="_blank"
								class="text-white text-decoration-none">Contact</a></li>
					</ul>
				</div>

				<div class="col-lg-4 mb-4">
					<h5 class="fw-bold mb-3">Contact Info</h5>
					<div class="mb-2">
						<i class="bi bi-telephone me-2"></i>
						<a href="tel:+6287869346769" class="text-white text-decoration-none">+62 878-6934-6769</a>
					</div>
					<div class="mb-2">
						<i class="bi bi-envelope me-2"></i>
						<a href="mailto:info@weddingorganizerbyJeWePe5.com"
							class="text-white text-decoration-none">info@weddingorganizerbyJeWePe5.com</a>
					</div>
					<div class="mb-2">
						<i class="bi bi-geo-alt me-2"></i>
						<span>Jakarta, Indonesia</span>
					</div>
				</div>
			</div>

			<hr class="my-4">

			<div class="row">
				<div class="col-12 text-center">
					<p class="mb-0">&copy; <?php echo date('Y'); ?>© 2025 Wedding Organizer - JeWePe 5. All rights reserved.</p>
					<small class="text-muted">Made for beautiful
						weddings</small>
				</div>
			</div>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
