<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Orders - Wedding Catalog Admin</title>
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
							<a class="nav-link" href="<?php echo site_url('admin/add_item'); ?>">
								<i class="bi bi-plus-circle me-2"></i>Add Item
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link active" href="<?php echo site_url('admin/view_orders'); ?>">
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
					<h1><i class="bi bi-list-check me-2"></i>Orders Management</h1>
					<a href="<?php echo site_url('admin/dashboard'); ?>" class="btn btn-secondary">
						<i class="bi bi-arrow-left me-2"></i>Back to Dashboard
					</a>
				</div>

				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-striped">
								<thead>
									<tr>
										<th>Order ID</th>
										<th>Item</th>
										<th>Customer Contact</th>
										<th>Booking Date</th>
										<th>Order Date</th>
										<th>Status</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php if (empty($orders)) : ?>
										<tr>
											<td colspan="7" class="text-center">No orders found</td>
										</tr>
									<?php else : ?>
										<?php foreach ($orders as $order) : ?>
											<tr>
												<td><?php echo $order->id; ?></td>
												<td><?php echo $order->item_name; ?></td>
												<td><?php echo $order->customer_contact; ?></td>
												<td><?php echo date('Y-m-d', strtotime($order->book_date)); ?></td>
												<td><?php echo date('Y-m-d H:i', strtotime($order->order_date)); ?></td>
												<td>
													<form method="post"
														action="<?php echo site_url('admin/update_order_status/'.$order->id); ?>"
														class="d-inline">
														<input type="hidden"
															name="<?php echo $this->security->get_csrf_token_name(); ?>"
															value="<?php echo $this->security->get_csrf_hash(); ?>">
														<select name="status" class="form-select form-select-sm"
															onchange="this.form.submit()">
															<option value="pending" <?php echo $order->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
															<option value="confirmed" <?php echo $order->status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
															<option value="completedd" <?php echo $order->status == 'completedd' ? 'selected' : ''; ?>>Completed</option>
														</select>
													</form>
												</td>
												<td>
													<form method="post"
														action="<?php echo site_url('admin/delete_order/'.$order->id); ?>"
														class="d-inline"
														onsubmit="return confirm('Are you sure you want to delete this order?')">
														<input type="hidden"
															name="<?php echo $this->security->get_csrf_token_name(); ?>"
															value="<?php echo $this->security->get_csrf_hash(); ?>">
														<button type="submit" class="btn btn-sm btn-danger">Delete</button>
													</form>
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
		</main>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
