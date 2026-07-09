<?php echo view('CarOwner/layouts/header'); ?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Rental Management</h2>
        <span class="badge bg-dark rounded-pill px-3 py-2">
            Total: <?= count($rentals) ?> Records
        </span>
    </div>

    <div class="d-flex gap-4 mb-3 border-bottom">
        <a href="<?= base_url('car-owner/rentals/upcoming/booking') ?>"
           class="text-decoration-none pb-2 fw-bold transition-all"
           style="color: <?= ($view_type ?? 'booking') === 'booking' ? '#9367ef' : '#6c757d' ?>;
                  border-bottom: 3px solid <?= ($view_type ?? 'booking') === 'booking' ? '#9367ef' : 'transparent' ?>;">
            <i class="fas fa-list-ul me-1"></i> Booking List
        </a>

        <a href="<?= base_url('car-owner/rentals/request/confirmation') ?>"
           class="text-decoration-none pb-2 fw-bold transition-all"
           style="color: <?= ($view_type ?? '') === 'confirmation' ? '#9367ef' : '#6c757d' ?>;
                  border-bottom: 3px solid <?= ($view_type ?? '') === 'confirmation' ? '#9367ef' : 'transparent' ?>;">
            <i class="fas fa-bell me-1"></i> Confirmations
        </a>
    </div>

    <div class="card shadow-lg border-0" style="border-radius: 20px;">
        <div class="card-body p-4">
            
            <?php if (($view_type ?? 'booking') === 'booking'): ?>
                <div class="d-flex gap-2 mb-4 bg-light p-2 rounded-pill" style="width: fit-content;">
                    <?php 
                        $tabs = [
                            'upcoming' => 'Upcoming',
                            'ongoing'  => 'Ongoing',
                            'cancel'   => 'Cancel'
                        ];
                        foreach($tabs as $key => $label): 
                    ?>
                        <a href="<?= base_url("car-owner/rentals/$key/booking") ?>"
                           class="btn rounded-pill px-4 fw-bold <?= $active_tab === $key ? 'btn-dark shadow' : 'text-muted' ?>"
                           style="<?= $active_tab === $key ? 'background-color: #9367ef; border:none;' : '' ?>">
                           <?= $label ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h4 class="fw-bold mb-4">
                <?= ($view_type === 'confirmation') ? 'New Reservations' : ucfirst($active_tab) . ' Bookings' ?>
            </h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-muted" style="background-color: #f8f9fa;">
                        <tr>
                            <th class="border-0 ps-3">No</th>
                            <th class="border-0">Renter</th>
                            <th class="border-0">Vehicle</th>
                            <th class="border-0">Period</th>
                            <th class="border-0">Total</th>
                            <th class="border-0">Status</th>
                            <?php if ($view_type === 'confirmation'): ?>
                                <th class="border-0 text-center">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($rentals)): ?>
                        <?php foreach ($rentals as $i => $row): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($row['renter_name']) ?></div>
                                    <small class="text-muted">ID: #<?= esc($row['booking_id'] ?? $row['id']) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= esc($row['car_name']) ?></div>
                                    <small class="badge bg-light text-dark border"><?= esc($row['plate_number'] ?? 'N/A') ?></small>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="far fa-calendar-alt text-primary me-1"></i>
                                        <?= date('d M', strtotime($row['start_date'])) ?> - <?= date('d M Y', strtotime($row['end_date'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">RM <?= number_format($row['total_price'], 2) ?></span>
                                </td>
                                <td>
                                    <?php
                                    $statusStyle = match ($row['status']) {
                                        'pending'   => 'background: #fff4e5; color: #b45d00;',
                                        'approved'  => 'background: #e6fcf5; color: #087f5b;',
                                        'rejected', 'cancelled' => 'background: #fff5f5; color: #c92a2a;',
                                        'completed' => 'background: #e7f5ff; color: #1971c2;',
                                        default     => 'background: #f8f9fa; color: #495057;'
                                    };
                                    ?>
                                    <span class="badge rounded-pill px-3 py-2" style="<?= $statusStyle ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>

                                <?php if ($view_type === 'confirmation'): ?>
                                    <td class="text-center">
                                        <?php if ($row['status'] === 'pending'): ?>
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                                <a href="<?= base_url('car-owner/updateStatus/'.($row['booking_id'] ?? $row['id']).'/approved') ?>"
                                                   class="btn btn-success border-0 px-3"
                                                   onclick="return confirm('Approve this booking?')">
                                                   <i class="fas fa-check"></i>
                                                </a>
                                                <a href="<?= base_url('car-owner/updateStatus/'.($row['booking_id'] ?? $row['id']).'/rejected') ?>"
                                                   class="btn btn-danger border-0 px-3"
                                                   onclick="return confirm('Reject this booking?')">
                                                   <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="<?= base_url('images/no-data.svg') ?>" alt="No data" style="width: 80px; opacity: 0.5;">
                                <p class="text-muted mt-3">No rental records found for this category.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php echo view('CarOwner/layouts/footer'); ?>