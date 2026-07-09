<?php echo view('CarOwner/layouts/header'); ?>

<style>
    /* Styling for Navy & Slate Report Module */
    .report-card { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; }
    .report-header-banner { background: #0f172a; padding: 30px; }
    .btn-dark-pill { background: #1e40af; color: #fff; padding: 12px 40px; border-radius: 50px; font-weight: 700; border: none; transition: 0.3s; }
    .btn-dark-pill:hover { background: #1e3a8a; }
    
    .type-pill { 
        padding: 8px 18px; border: 1px solid #cbd5e1; border-radius: 50px; 
        cursor: pointer; font-size: 13px; font-weight: 500; margin-right: 8px; margin-bottom: 8px;
        color: #64748b;
    }
    .btn-check:checked + .type-pill { background: #1e40af; color: #fff; border-color: #1e40af; }
    
    .upload-zone-wrapper { 
        border: 2px dashed #cbd5e1; border-radius: 12px; padding: 25px; 
        text-align: center; background: #f8fafc; cursor: pointer;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="report-card shadow-sm mb-5">
                <div class="report-header-banner">
                    <h3 class="fw-bold mb-1 text-white">Incident Reporting</h3>
                    <p class="mb-0 text-white opacity-75 small">Formalize your documentation for accidents or vehicle maintenance issues.</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="<?= base_url('car-owner/report/submit') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="fw-bold small text-muted mb-2">Vehicle Involved</label>
                                <select name="car_id" class="form-select p-3" required>
                                    <option value="">-- Choose Vehicle --</option>
                                    <?php foreach($cars as $car): ?>
                                        <option value="<?= $car['id'] ?>"><?= esc($car['car_name']) ?> (<?= esc($car['plate_number']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="fw-bold small text-muted mb-2">Related Booking ID</label>
                                <select name="booking_id" class="form-select p-3" required>
                                    <option value="">-- Choose Booking --</option>
                                    <?php foreach($bookings as $b): ?>
                                        <option value="<?= $b['id'] ?>">BKG-<?= $b['id'] ?> | <?= esc($b['renter_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold small text-muted mb-3">Incident Category</label>
                            <div class="d-flex flex-wrap">
                                <?php $types = ['Damage', 'Accident', 'Late Return', 'Cleanliness', 'Other'];
                                foreach($types as $type): ?>
                                    <input type="radio" class="btn-check" name="problem_type" id="type_<?= $type ?>" value="<?= $type ?>" required>
                                    <label class="type-pill" for="type_<?= $type ?>"><?= $type ?></label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold small text-muted mb-2">Detailed Description</label>
                            <textarea name="description" class="form-control p-3" rows="3" placeholder="Provide context regarding the incident..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold small text-muted mb-2">Evidence Attachment</label>
                            <div class="upload-zone-wrapper">
                                <input type="file" name="evidence_file" class="form-control">
                                <small class="text-muted d-block mt-2">JPG, PNG, MP4 (Max 5MB)</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3">
                            <button type="button" onclick="history.back()" class="btn btn-outline-secondary rounded-pill px-4">Cancel</button>
                            <button type="submit" class="btn-dark-pill px-5">File Report</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- History Table -->
            <div class="card shadow-sm border-0">
                <div class="p-4 border-bottom bg-white rounded-top">
                    <h5 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i>Report Archive</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Vehicle</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Evidence</th>
                                <th class="pe-4">Resolution Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($my_reports)): foreach ($my_reports as $report): ?>
                                <tr>
                                    <td class="ps-4 small"><?= date('d M, Y', strtotime($report['submitted_at'])) ?></td>
                                    <td class="fw-bold small"><?= esc($report['car_name']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= esc($report['problem_type']) ?></span></td>
                                    <td>
                                        <span class="badge <?= ($report['status'] == 'resolved') ? 'bg-success' : 'bg-warning text-dark' ?> rounded-pill">
                                            <?= ucfirst($report['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                            $filePath = FCPATH . 'uploads/reports/' . $report['evidence_file'];
                                            if (!empty($report['evidence_file']) && file_exists($filePath)): 
                                        ?>
                                            <a href="<?= base_url('uploads/reports/' . $report['evidence_file']) ?>" target="_blank" class="text-primary small fw-bold">View</a>
                                        <?php else: ?> <span class="text-muted small">N/A</span> <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-muted small"><?= $report['admin_note'] ?: 'Pending Review' ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted small">No archive records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (session()->getFlashdata('success')) : ?>
            Swal.fire({
                title: 'Success!',
                text: "<?= session()->getFlashdata('success') ?>",
                icon: 'success',
                confirmButtonColor: '#1e40af'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Swal.fire({
                title: 'Error!',
                text: "<?= session()->getFlashdata('error') ?>",
                icon: 'error',
                confirmButtonColor: '#dc2626'
            });
        <?php endif; ?>
    });
</script>

<?php echo view('CarOwner/layouts/footer'); ?>