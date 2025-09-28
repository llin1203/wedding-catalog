<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Dashboard - Wedding Catalog</title>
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

		.stats-card {
			transition: transform 0.2s;
		}

		.stats-card:hover {
			transform: translateY(-2px);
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
						Wedding Organizer JeWePe 5 - Admin
					</h5>
					<ul class="nav flex-column">
						<li class="nav-item">
							<a class="nav-link active" href="<?php echo site_url('admin/dashboard'); ?>">
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?php echo site_url('admin/add_item'); ?>">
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
					<h1><i class="bi bi-house-door me-2"></i>Dashboard</h1>
					<div class="d-flex align-items-center">
						<span class="text-muted me-3">
							<i class="bi bi-person-circle me-1"></i>
							<?php echo $this->session->userdata('admin_email'); ?>
						</span>
						<a href="<?php echo site_url('admin/logout'); ?>"
							class="btn btn-outline-danger btn-sm d-md-none">
							<i class="bi bi-box-arrow-right"></i>
						</a>
					</div>
				</div>

				<!-- Statistics Cards -->
				<div class="row mb-4">
					<div class="col-md-3 mb-3">
						<div class="card stats-card border-primary">
							<div class="card-body text-center">
								<i class="bi bi-box-seam display-4 text-primary mb-2"></i>
								<h3 class="card-title"><?php echo $stats['total_items']; ?></h3>
								<p class="card-text text-muted">Total Items</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 mb-3">
						<div class="card stats-card border-success">
							<div class="card-body text-center">
								<i class="bi bi-check-circle display-4 text-success mb-2"></i>
								<h3 class="card-title"><?php echo $stats['active_items']; ?></h3>
								<p class="card-text text-muted">Active Items</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 mb-3">
						<div class="card stats-card border-info">
							<div class="card-body text-center">
								<i class="bi bi-receipt display-4 text-info mb-2"></i>
								<h3 class="card-title"><?php echo $stats['total_orders']; ?></h3>
								<p class="card-text text-muted">Total Orders</p>
							</div>
						</div>
					</div>
					<div class="col-md-3 mb-3">
						<div class="card stats-card border-warning">
							<div class="card-body text-center">
								<i class="bi bi-clock display-4 text-warning mb-2"></i>
								<h3 class="card-title"><?php echo $stats['pending_orders']; ?></h3>
								<p class="card-text text-muted">Pending Orders</p>
							</div>
						</div>
					</div>
				</div>

				<!-- Order Status Overview -->
				<div class="row mb-4">
					<div class="col-md-8">
						<div class="card">
							<div class="card-header">
								<h5><i class="bi bi-bar-chart me-2"></i>Order Status Overview</h5>
							</div>
							<div class="card-body">
								<div class="row text-center">
									<div class="col-md-4">
										<div class="p-3 bg-warning bg-opacity-10 rounded">
											<h4 class="text-warning"><?php echo $stats['pending_orders']; ?></h4>
											<small class="text-muted">Pending</small>
										</div>
									</div>
									<div class="col-md-4">
										<div class="p-3 bg-info bg-opacity-10 rounded">
											<h4 class="text-info"><?php echo $stats['confirmed_orders']; ?></h4>
											<small class="text-muted">Confirmed</small>
										</div>
									</div>
									<div class="col-md-4">
										<div class="p-3 bg-success bg-opacity-10 rounded">
											<h4 class="text-success"><?php echo $stats['completedd_orders']; ?></h4>
											<small class="text-muted">Completed</small>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card">
							<div class="card-header">
								<h5><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
							</div>
							<div class="card-body">
								<div class="d-grid gap-2">
									<a href="<?php echo site_url('admin/add_item'); ?>" class="btn btn-primary">
										<i class="bi bi-plus-circle me-2"></i>Add New Item
									</a>
									<a href="<?php echo site_url('admin/view_orders'); ?>" class="btn btn-info">
										<i class="bi bi-list-check me-2"></i>View All Orders
									</a>
									<a href="<?php echo site_url('admin/reports'); ?>" class="btn btn-secondary">
										<i class="bi bi-graph-up me-2"></i>Generate Report
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Recent Orders -->
				<div class="row">
					<div class="col-md-6">
						<div class="card">
							<div class="card-header d-flex justify-content-between align-items-center">
								<h5><i class="bi bi-clock-history me-2"></i>Recent Orders</h5>
								<a href="<?php echo site_url('admin/view_orders'); ?>"
									class="btn btn-sm btn-outline-primary">View All</a>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-hover">
										<thead>
											<tr>
												<th>Item</th>
												<th>Customer</th>
												<th>Booking Date</th>
												<th>Status</th>
											</tr>
										</thead>
										<tbody>
											<?php if (empty($recent_orders)) : ?>
												<tr>
													<td colspan="4" class="text-center text-muted">No recent orders</td>
												</tr>
											<?php else : ?>
												<?php foreach ($recent_orders as $order) : ?>
													<tr>
														<td><?php echo $order->item_name; ?></td>
														<td><?php echo $order->customer_contact; ?></td>
														<td><?php echo date('M d, Y', strtotime($order->book_date)); ?></td>
														<td>
															<span
																class="badge bg-<?php
																echo $order->status == 'pending' ? 'warning' :
																	($order->status == 'confirmed' ? 'info' : 'success'); ?>">
																<?php echo ucfirst($order->status); ?>
															</span>
														</td>
													</tr>
												<?php endforeach; ?>
											<?php endif; ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-6">
						<div class="card">
							<div class="card-header">
								<h5><i class="bi bi-box-seam me-2"></i>Catalog Items</h5>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-hover">
										<thead>
											<tr>
												<th>Name</th>
												<th>Price</th>
												<th>Status</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach (array_slice($catalog_items, 0, 5) as $item) : ?>
												<tr>
													<td><?php echo $item->name; ?></td>
													<td>Rp. <?php echo $item->price; ?></td>
													<td>
														<span
															class="badge bg-<?php echo $item->status == 'active' ? 'success' : 'secondary'; ?>">
															<?php echo ucfirst($item->status); ?>
														</span>
													</td>
													<td>
														<a href="<?php echo site_url('admin/edit_item/'.$item->id); ?>"
															class="btn btn-sm btn-outline-warning me-1">
															<i class="bi bi-pencil"></i>
														</a>
														<a href="<?php echo site_url('admin/delete_item/'.$item->id); ?>"
															class="btn btn-sm btn-outline-danger"
															onclick="return confirm('Are you sure?')">
															<i class="bi bi-trash"></i>
														</a>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
								<div class="text-center mt-3">
									<a href="<?php echo site_url('admin/add_item'); ?>" class="btn btn-primary btn-sm">
										<i class="bi bi-plus-circle me-1"></i>Add New Item
									</a>
								</div>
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
