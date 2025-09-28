<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>JeWePe 5 - Wedding Catalog</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
	<style>
		.hero-section {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 80px 0;
			margin-bottom: 50px;
		}

		.gallery-item {
			transition: transform 0.3s ease, box-shadow 0.3s ease;
			border: none;
			border-radius: 15px;
			overflow: hidden;
		}

		.gallery-item:hover {
			transform: translateY(-10px);
			box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
		}

		.gallery-img {
			height: 250px;
			object-fit: cover;
			transition: transform 0.3s ease;
		}

		.gallery-item:hover .gallery-img {
			transform: scale(1.05);
		}

		.price-badge {
			position: absolute;
			top: 15px;
			right: 15px;
			background: rgba(255, 255, 255, 0.9);
			color: #333;
			padding: 5px 15px;
			border-radius: 20px;
			font-weight: bold;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
							<a class="nav-link active" href="<?php echo site_url('catalog'); ?>">
								<i class="bi bi-house-door me-1"></i>Home
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#gallery">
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
			<div class="container text-center">
				<h1 class="display-4 fw-bold mb-3">A Beautiful Wedding Collection</h1>
				<p class="lead mb-4">Discover our collection of wedding items and book your special day!</p>
				<a href="#gallery" class="btn btn-light btn-lg">
					<i class="bi bi-images me-2"></i>Explore The Gallery
				</a>
			</div>
		</section>
	</header>

	<!-- Main Content - Gallery -->
	<main class="container mb-5">
		<div id="gallery" class="row">
			<div class="col-12 text-center mb-5">
				<h2 class="display-5 fw-bold text-primary mb-3">Our Collection</h2>
				<p class="lead text-muted">Choose from our beautiful selection of wedding items</p>
			</div>

			<?php if (empty($items)) : ?>
				<div class="col-12 text-center">
					<div class="alert alert-info">
						<i class="bi bi-info-circle me-2"></i>
						No items available at the moment. Please check back later.
					</div>
				</div>
			<?php else : ?>
				<?php foreach ($items as $item) : ?>
					<div class="col-lg-4 col-md-6 mb-4">
						<div class="card gallery-item h-100 position-relative">
							<?php if ($item->image) : ?>
								<div class="position-relative overflow-hidden">
									<img src="<?php echo base_url('uploads/'.$item->image); ?>" class="card-img-top gallery-img"
										alt="<?php echo $item->name; ?>">
									<div class="price-badge">Rp.<?php echo number_format($item->price, 2); ?></div>
								</div>
							<?php else : ?>
								<div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
									<i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
								</div>
							<?php endif; ?>

							<div class="card-body d-flex flex-column">
								<h5 class="card-title fw-bold"><?php echo $item->name; ?></h5>
								<p class="card-text text-muted flex-grow-1">
									<?php echo strlen($item->description) > 120 ? substr($item->description, 0, 120).'...' : $item->description; ?>
								</p>

								<div class="mt-auto">
									<a href="<?php echo site_url('catalog/item/'.$item->id); ?>" class="btn btn-primary w-100">
										<i class="bi bi-eye me-2"></i>View Details
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<!-- Call to Action -->
		<div class="row mt-5">
			<div class="col-12 text-center">
				<div class="card bg-primary text-white border-0 shadow">
					<div class="card-body py-5">
						<h3 class="card-title mb-3">Ready to Book Your Special Day?</h3>
						<p class="card-text mb-4">Browse our collection and secure your booking date today</p>
						<a href="#gallery" class="btn btn-light btn-lg">
							<i class="bi bi-arrow-up-circle me-2"></i>Back to Gallery
						</a>
					</div>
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
				</div>

				<div class="col-lg-4 mb-4">
					<h5 class="fw-bold mb-3">Quick Links</h5>
					<ul class="list-unstyled">
						<li class="mb-2"><a href="<?php echo site_url('catalog'); ?>"
								class="text-white text-decoration-none">Home</a></li>
						<li class="mb-2"><a href="#gallery" class="text-white text-decoration-none">Gallery</a></li>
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
					<p class="mb-0">&copy; <?php echo date('Y'); ?> Wedding Organizer - JeWePe 5. All rights reserved.</p>
					<small class="text-muted">Made for beautiful
						weddings</small>
				</div>
			</div>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Smooth scrolling for anchor links
		document.querySelectorAll('a[href^="#"]').forEach(anchor => {
			anchor.addEventListener('click', function (e) {
				e.preventDefault();
				const target = document.querySelector(this.getAttribute('href'));
				if (target) {
					target.scrollIntoView({
						behavior: 'smooth',
						block: 'start'
					});
				}
			});
		});

		// Add animation on scroll
		const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.style.opacity = '1';
					entry.target.style.transform = 'translateY(0)';
				}
			});
		}, observerOptions);

		// Initially hide gallery items
		document.querySelectorAll('.gallery-item').forEach(item => {
			item.style.opacity = '0';
			item.style.transform = 'translateY(20px)';
			item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
			observer.observe(item);
		});
	</script>
</body>

</html>
