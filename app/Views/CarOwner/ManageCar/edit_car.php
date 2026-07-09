<?php echo view('CarOwner/layouts/header'); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 30px;">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4 text-center">Update Vehicle Info</h2>

                    <form method="POST" action="<?= base_url('car-owner/editCar/' . $car['id']); ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="text-center mb-4">
                            <label class="form-label d-block fw-bold">Current Photo</label>
                            <img src="<?= base_url('uploads/cars/' . ($car['car_image'] ?? 'default.png')) ?>" 
                                 style="width: 200px; height: 130px; object-fit: cover; border-radius: 20px; border: 2px solid #000;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Change Car Photo</label>
                            <input type="file" class="form-control rounded-pill px-3" name="car_image" accept="image/*">
                            <small class="text-muted ms-2">Leave blank to keep current photo</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Car Model</label>
                            <input type="text" class="form-control rounded-pill px-3" name="car_name" 
                                value="<?= esc($car['car_name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Brand</label>
                            <input type="text" class="form-control rounded-pill px-3" name="brand" 
                                value="<?= esc($car['brand']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Plate Number</label>
                            <input type="text" class="form-control rounded-pill px-3" name="plate_number" 
                                value="<?= esc($car['plate_number']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select class="form-select rounded-pill px-3" name="status" required>
                                <option value="available" <?= $car['status']=='available' ? 'selected' : '' ?>>Available</option>
                                <option value="unavailable" <?= $car['status']=='unavailable' ? 'selected' : '' ?>>Unavailable</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Price per Day (RM)</label>
                            <input type="number" step="0.01" class="form-control rounded-pill px-3" name="price_per_day" 
                                value="<?= esc($car['price_per_day']) ?>" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-dark rounded-pill py-2 fw-bold">Save Changes</button>
                            <a href="<?= base_url('car-owner/manageCars'); ?>" class="btn btn-link text-muted">Back to List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('CarOwner/layouts/footer'); ?>