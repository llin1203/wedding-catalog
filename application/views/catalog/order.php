<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Order <?php echo $item->name; ?> - Wedding Organizer - JeWePe 5</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
	<style>
		.hero-section {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 60px 0;
		}

		.order-card {
			border: none;
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
			overflow: hidden;
		}

		.order-header {
			background: linear-gradient(45deg, #ff6b6b, #ee5a24);
			color: white;
			padding: 20px;
		}

		.product-summary {
			background: #f8f9fa;
			border-radius: 10px;
			padding: 20px;
			margin-bottom: 20px;
		}

		.form-control:focus {
			border-color: #007bff;
			box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
		}

		.btn-order {
			background: linear-gradient(45deg, #28a745, #20c997);
			border: none;
			padding: 12px 30px;
			font-size: 1.1rem;
			font-weight: bold;
			transition: transform 0.2s ease;
		}

		.btn-order:hover {
			transform: translateY(-2px);
			background: linear-gradient(45deg, #218838, #1aa085);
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
					<span class="fw-bold">Wedding Organizer - JeWePe 5
</span>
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
						<li class="breadcrumb-item"><a href="<?php echo site_url('catalog/item/'.$item->id); ?>"
								class="text-white text-decoration-none"><?php echo $item->name; ?></a></li>
						<li class="breadcrumb-item active text-white" aria-current="page">Order</li>
					</ol>
				</nav>
				<h1 class="display-5 fw-bold">Book Your Special Day</h1>
				<p class="lead">Complete your booking for <?php echo $item->name; ?></p>
			</div>
		</section>
	</header>

	<!-- Main Content -->
	<main class="container my-5">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="order-card">
					<div class="order-header text-center">
						<i class="bi bi-calendar-plus display-4 mb-2"></i>
						<h3 class="fw-bold">Order Details</h3>
						<p class="mb-0">Fill in your information to secure your booking</p>
					</div>

					<div class="card-body p-4">
						<!-- Product Summary -->
						<div class="product-summary">
							<div class="row align-items-center">
								<div class="col-md-3 text-center">
									<?php if ($item->image) : ?>
										<img src="<?php echo base_url('uploads/'.$item->image); ?>"
											class="img-fluid rounded" alt="<?php echo $item->name; ?>"
											style="max-height: 100px;">
									<?php else : ?>
										<div class="bg-light d-flex align-items-center justify-content-center rounded"
											style="height: 100px;">
											<i class="bi bi-image text-muted"></i>
										</div>
									<?php endif; ?>
								</div>
								<div class="col-md-9">
									<h4 class="fw-bold"><?php echo $item->name; ?></h4>
									<p class="text-muted mb-2">
										<?php echo substr($item->description, 0, 100).(strlen($item->description) > 100 ? '...' : ''); ?>
									</p>
									<div class="d-flex justify-content-between align-items-center">
										<span
											class="h5 text-primary fw-bold mb-0">Rp.<?php echo number_format($item->price, 2); ?></span>
									</div>
								</div>
							</div>
						</div>

						<!-- Order Form -->
						<?php echo form_open('catalog/order/'.$item->id); ?>

						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="customer_contact" class="form-label fw-bold">
									<i class="bi bi-person me-1"></i>Contact Information *
								</label>
								<input type="text" class="form-control form-control-lg" id="customer_contact"
									name="customer_contact" value="<?php echo set_value('customer_contact'); ?>"
									placeholder="Phone or Email" required>
								<?php echo form_error('customer_contact'); ?>
								<div class="form-text">We'll use this to confirm your booking via WhatsApp</div>
							</div>

							<div class="col-md-6 mb-3">
								<label for="book_date" class="form-label fw-bold">
									<i class="bi bi-calendar-date me-1"></i>Booking Date *
								</label>
								<input type="date" class="form-control form-control-lg" id="book_date" name="book_date"
									value="<?php echo set_value('book_date'); ?>" required>
								<?php echo form_error('book_date'); ?>
								<div class="form-text">Choose your preferred wedding date</div>
							</div>
						</div>

						<!-- WhatsApp Info -->
						<div class="alert alert-success">
							<i class="bi bi-whatsapp me-2"></i>
							<strong>Instant Confirmation:</strong> After submitting, you'll be redirected to WhatsApp
							for immediate confirmation and payment details.
						</div>

						<div class="d-grid gap-2 mt-4">
							<button type="submit" class="btn btn-success btn-lg btn-order">
								<i class="bi bi-send me-2"></i>Complete Booking & Contact via WhatsApp
							</button>
							<div class="text-center">
								<a href="<?php echo site_url('catalog/item/'.$item->id); ?>"
									class="btn btn-outline-secondary">
									<i class="bi bi-arrow-left me-2"></i>Back to Item Details
								</a>
							</div>
						</div>

						<?php echo form_close(); ?>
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
						Wedding Organizer - JeWePe 5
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
						<a href="mailto:info@weddingcatalog.com"
							class="text-white text-decoration-none">info@weddingcatalog.com</a>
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
					<p class="mb-0">&copy; <?php echo date('Y'); ?> © 2025 Wedding Organizer - JeWePe 5. All rights reserved.</p>
					<small class="text-muted">Made for beautiful
						weddings</small>
				</div>
			</div>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Set minimum date to today
		const today = new Date().toISOString().split('T')[0];
		document.getElementById('book_date').setAttribute('min', today);

		// Auto-format contact input
		document.getElementById('customer_contact').addEventListener('input', function (e) {
			// Basic email or phone validation hint
			const value = e.target.value;
			const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;

			if (emailRegex.test(value)) {
				e.target.setCustomValidity('');
			} else if (phoneRegex.test(value.replace(/\s/g, ''))) {
				e.target.setCustomValidity('');
			} else if (value.length > 0) {
				e.target.setCustomValidity('Please enter a valid email or phone number');
			} else {
				e.target.setCustomValidity('');
			}
		});
	</script>
</body>

</html>
