<?php echo view('CarOwner/layouts/header'); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 30px;">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4 text-center">Add New Vehicle</h2>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= base_url('car-owner/createCar'); ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Car Photo</label>
                            <input type="file" class="form-control rounded-pill px-3" name="car_image" accept="image/*" required>
                        </div>

                        <!-- Brand Dropdown -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Car Brand</label>
                            <select name="brand" id="brand" class="form-select" required onchange="updateModels()">
                                <option value="">-- Select Brand --</option>
                                <option value="Perodua" <?= set_select('brand', 'Perodua') ?>>Perodua</option>
                                <option value="Proton" <?= set_select('brand', 'Proton') ?>>Proton</option>
                                <option value="Toyota" <?= set_select('brand', 'Toyota') ?>>Toyota</option>
                                <option value="Honda" <?= set_select('brand', 'Honda') ?>>Honda</option>
                            </select>
                        </div>

                        <!-- Model Dropdown -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Car Model</label>
                            <select name="car_name" id="car_name" class="form-select" required>
                                <?php if(set_value('brand') && set_value('car_name')): ?>
                                    <option value="<?= set_value('car_name') ?>" selected><?= set_value('car_name') ?></option>
                                <?php else: ?>
                                    <option value="">-- Select Brand First --</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Plate Number</label>
                                <input type="text" class="form-control rounded-pill px-3" name="plate_number" 
                                    value="<?= set_value('plate_number') ?>" placeholder="JQF1354" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Daily Price (RM)</label>
                                <input type="number" step="0.01" class="form-control rounded-pill px-3" name="price_per_day" 
                                    value="<?= set_value('price_per_day') ?>" placeholder="150.00" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Car Location (Area)</label>
                            <input type="text" class="form-control rounded-pill px-3" name="location" 
                                value="<?= set_value('location') ?>" placeholder="e.g. Gong Badak or Kuala Terengganu" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-dark rounded-pill py-2 fw-bold">Register Vehicle</button>
                            <a href="<?= base_url('car-owner/manageCars'); ?>" class="btn btn-link text-muted text-decoration-none">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const carData = {
    "Perodua": ["Myvi", "Bezza", "Axia", "Alza", "Ativa", "Aruz"],
    "Proton": ["Saga", "Persona", "X50", "X70", "X90", "S70", "Iriz"],
    "Toyota": ["Vios", "Yaris", "Veloz", "Hilux", "Corolla Cross"],
    "Honda": ["City", "Civic", "HR-V", "CR-V", "WR-V"]
};

function updateModels() {
    const brandSelect = document.getElementById("brand");
    const modelSelect = document.getElementById("car_name");
    const selectedBrand = brandSelect.value;

    // Clear current options
    modelSelect.innerHTML = '<option value="">-- Select Model --</option>';

    if (carData[selectedBrand]) {
        carData[selectedBrand].forEach(model => {
            let option = document.createElement("option");
            option.value = model;
            option.text = model;

            // Pre-select if form validation failed
            if ("<?= set_value('car_name') ?>" === model) {
                option.selected = true;
            }

            modelSelect.appendChild(option);
        });
    }
}

// Auto-populate model on page load if brand is already set (for validation persistence)
window.addEventListener('DOMContentLoaded', () => {
    if ("<?= set_value('brand') ?>") {
        updateModels();
    }
});
</script>

<?php echo view('CarOwner/layouts/footer'); ?>
