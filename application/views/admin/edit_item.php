<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Catalog Item - Wedding Catalog Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
	<style>
		.sidebar {
			min-height: 100vh;
			background: #343a40;
			color: white;
		}

		.sidebar .nav-link {
			color: rgba(255, 255, 255, .75);
			padding: 0.75rem 1rem;
		}

		.sidebar .nav-link:hover {
			color: white;
			background: rgba(255, 255, 255, .1);
		}

		.sidebar .nav-link.active {
			color: white;
			background: #0d6efd;
		}

		.main-content {
			margin-left: 250px;
		}
	</style>
</head>

<body>
	<!-- Sidebar -->
	<div class="d-flex">
		<nav class="sidebar col-md-2 d-none d-md-block">
			<div class="sidebar-sticky">
				<div class="p-3">
					<h5 class="text-white mb-4">
						<i class="bi bi-heart-fill me-2"></i>
						Wedding Admin
					</h5>
					<ul class="nav flex-column">
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('admin/dashboard'); ?>">
								<i class="bi bi-house-door me-2"></i>Dashboard
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link active" href="<?php echo site_url('admin/add_item'); ?>">
								<i class="bi bi-plus-circle me-2"></i>Add Item
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('admin/view_orders'); ?>">
								<i class="bi bi-list-check me-2"></i>Orders
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('admin/reports'); ?>">
								<i class="bi bi-graph-up me-2"></i>Reports
							</a>
						</li>
					</ul>
				</div>
				<div class="p-3 mt-auto">
					<a href="<?php echo site_url('admin/logout'); ?>" class="btn btn-outline-light w-100">
						<i class="bi bi-box-arrow-right me-2"></i>Logout
					</a>
				</div>
			</div>
		</nav>

		<!-- Main Content -->
		<main class="flex-fill">
			<div class="container-fluid p-4">
				<div class="d-flex justify-content-between align-items-center mb-4">
					<h1><i class="bi bi-pencil me-2"></i>Edit Catalog Item</h1>
					<a href="<?php echo site_url('admin/dashboard'); ?>" class="btn btn-secondary">
						<i class="bi bi-arrow-left me-2"></i>Back to Dashboard
					</a>
				</div>

				<div class="row justify-content-center">
					<div class="col-md-8">
						<div class="card">
							<div class="card-body">
								<?php echo form_open_multipart('admin/edit_item/'.$item->id); ?>
								<div class="mb-3">
									<label for="name" class="form-label">Item Name *</label>
									<input type="text" class="form-control" id="name" name="name"
										value="<?php echo set_value('name', $item->name); ?>" required>
									<?php echo form_error('name'); ?>
								</div>
								<div class="mb-3">
									<label for="description" class="form-label">Description</label>
									<textarea class="form-control" id="description" name="description"
										rows="3"><?php echo set_value('description', $item->description); ?></textarea>
								</div>
								<div class="mb-3">
									<label for="price" class="form-label">Price *</label>
									<input type="number" class="form-control" id="price" name="price" step="0.01"
										value="<?php echo set_value('price', $item->price); ?>" required>
									<?php echo form_error('price'); ?>
								</div>
								<div class="mb-3">
									<label for="image" class="form-label">Image</label>
									<input type="file" class="form-control" id="image" name="image" accept="image/*">
									<div class="form-text">Leave empty to keep current image. Allowed formats: JPG,
										JPEG, PNG, GIF. Max size: 2MB</div>
									<?php if ($item->image) : ?>
										<div class="mt-2">
											<small class="text-muted">Current image:</small><br>
											<img src="<?php echo base_url('uploads/'.$item->image); ?>" alt="Current image"
												style="max-width: 200px; border-radius: 5px;">
										</div>
									<?php endif; ?>
								</div>
								<button type="submit" class="btn btn-primary">
									<i class="bi bi-check-circle me-2"></i>Update Item
								</button>
								<a href="<?php echo site_url('admin/dashboard'); ?>" class="btn btn-secondary ms-2">
									<i class="bi bi-x-circle me-2"></i>Cancel
								</a>
								<?php echo form_close(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
