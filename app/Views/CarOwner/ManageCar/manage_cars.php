<?php echo view('CarOwner/layouts/header'); ?>

<!-- Container and Spacing kept as original -->
<div class="container-fluid py-4 px-5">
    <div class="d-flex justify-content-between align-items-start mb-5">
        <div>
            <h1 class="fw-bold mb-3">My Vehicles</h1>
            <div class="px-4 py-2 border border-secondary rounded-pill bg-white fw-bold d-inline-block">
                Total Car: <span id="total-count"><?= count($cars) ?></span>
            </div>
        </div>
        <a href="<?= base_url('car-owner/createCar'); ?>" class="btn btn-primary-navy rounded-pill px-4 py-2 fw-bold shadow-sm">
            <i class="fas fa-plus me-2"></i> Add New Car
        </a>
    </div>

    <div class="mt-4">
        <?php if (!empty($cars)): ?>
            <?php foreach ($cars as $car): ?>
                <!-- Kept your original row structure but applied modern card styling -->
                <div class="vehicle-row shadow-sm border" id="car-row-<?= $car['id'] ?>" style="background:#fff; border-radius:12px; padding:20px; margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
                    <div class="d-flex align-items-center">
                        <?php 
                            $imgName = !empty($car['car_image']) ? $car['car_image'] : 'default_car.jpg';
                            $imgPath = base_url('images/' . $imgName);
                        ?>
                        <img src="<?= $imgPath; ?>" class="rounded-3 me-4" style="width:80px; height:80px; object-fit:cover;" alt="Car">
                        <div>
                            <h5 class="mb-1 fw-bold"><?= esc($car['car_name']) ?></h5>
                            <h6 class="mb-1 text-muted small"><?= esc($car['brand']) ?> • <?= esc($car['plate_number']) ?></h6>
                            <p class="text-muted mb-0 small">RM <?= number_format($car['price_per_day'], 2) ?> / day</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <?php $statusBg = ($car['status'] == 'available') ? 'bg-success' : 'bg-secondary'; ?>
                        <div class="status-pill <?= $statusBg ?> me-4 px-3 py-1 text-white rounded-pill small fw-bold"><?= ucfirst($car['status']) ?></div>
                        
                        <div class="d-flex">
                            <a href="<?= base_url('car-owner/editCar/' . $car['id']) ?>" class="btn btn-outline-primary btn-sm rounded-circle me-2"><i class="fas fa-pencil-alt"></i></a>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="confirmDelete(<?= $car['id'] ?>, '<?= esc($car['car_name']) ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 card">
                <h4 class="text-muted">No vehicles found.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php echo view('CarOwner/layouts/footer'); ?>