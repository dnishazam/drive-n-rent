<?= view('CarOwner/layouts/header'); ?>

<div class="container-fluid py-4">

    <div class="row mb-5 g-4">
        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <h6 class="fw-bold">Pending Request</h6>
                <div class="stat-circle"><?= $pendingBookings ?? 0 ?></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <h6 class="fw-bold">Active Renter</h6>
                <div class="stat-circle"><?= $activeRentals ?? 0 ?></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <h6 class="fw-bold">Upcoming Booking</h6>
                <div class="stat-circle"><?= $upcomingBookings ?? 0 ?></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <h6 class="fw-bold">Total Car List</h6>
                <div class="stat-circle"><?= $totalCarList ?? 0 ?></div>
            </div>
        </div>
    </div>

    <div class="row mb-5 g-4">

        <div class="col-md-7">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold text-dark">Monthly Performance</h5>
                </div>
                <div class="card-body">
                    <div style="position:relative; height:320px;">
                        <canvas id="ownerAnalyticsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">

            <div class="earning-box mb-4 shadow-sm">
                <h5 class="fw-bold text-dark">Current Earnings</h5>
                <h2 class="earning-value">
                    RM <?= number_format($currentMonthEarnings ?? 0, 0) ?>
                </h2>
            </div>

            <div class="earning-box mb-4 shadow-sm">
                <h5 class="fw-bold text-dark">Total Earnings</h5>
                <h2 class="earning-value">
                    RM <?= number_format($totalEarnings ?? 0, 0) ?>
                </h2>
            </div>

            <div class="action-card card border-dark shadow-sm" style="border-radius:20px;">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('car-owner/manageCars'); ?>" class="btn btn-sm btn-primary py-2 rounded-pill">Manage Cars</a>
                        <a href="<?= base_url('car-owner/rentals'); ?>" class="btn btn-sm btn-info text-white py-2 rounded-pill">View Bookings</a>
                        <a href="<?= base_url('car-owner/createCar'); ?>" class="btn btn-sm btn-success py-2 rounded-pill">Add New Car</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius:20px; overflow: hidden;">
                <div class="card-header bg-dark py-3">
                    <h5 class="mb-0 text-white">Recent Bookings History</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Car Model</th>
                                    <th>Renter</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentBookings)): ?>
                                    <?php foreach ($recentBookings as $booking): ?>
                                        <tr>
                                            <td class="ps-4">#<?= $booking['id'] ?></td>
                                            <td class="fw-bold"><?= esc($booking['car_name']) ?></td>
                                            <td><?= esc($booking['renter_name'] ?? 'Guest') ?></td>
                                            <td>
                                                <span class="badge rounded-pill bg-<?= 
                                                    $booking['status'] === 'approved' ? 'success' : 
                                                    ($booking['status'] === 'pending' ? 'warning' : 'danger') 
                                                ?>">
                                                    <?= ucfirst($booking['status']) ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-4 fw-bold">
                                                RM <?= number_format($booking['total_price'], 2) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            No recent activity found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('CarOwner/layouts/footer'); ?>