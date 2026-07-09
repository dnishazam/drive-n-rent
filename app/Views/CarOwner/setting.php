<?php echo view('CarOwner/layouts/header'); ?>

<div class="container">
    <div class="profile-container">
        <h1 class="profile-title">Profile</h1>

        <?php
        $imgPath = 'uploads/profiles/' . ($user['profile_picture'] ?? '');
        $src = (!empty($user['profile_picture']) && file_exists(FCPATH . $imgPath))
            ? base_url($imgPath)
            : base_url('uploads/profiles/default-user.png');
        ?>

        <img src="<?= $src ?>" class="profile-img shadow">

        <div class="profile-details shadow-sm">
            <div class="detail-row"><span class="detail-label">Name</span><?= esc($user['fullname']) ?></div>
            <div class="detail-row"><span class="detail-label">Owner ID</span><?= esc($user['ownid']) ?></div>
            <div class="detail-row"><span class="detail-label">Phone</span><?= esc($user['contact']) ?></div>
            <div class="detail-row"><span class="detail-label">Email</span><?= esc($user['email']) ?></div>
            <div class="detail-row" style="border:none"><span class="detail-label">Address</span><?= esc($user['address']) ?></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-dark-pill" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                Edit Profile
            </button>
            <br>
            <button class="btn btn-outline-dark rounded-pill mt-3 px-4"
                    data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="fas fa-key me-2"></i>Change Password
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Edit Profile</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?= base_url('car-owner/profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Profile Photo</label>
                        <input type="file" name="profile_picture" class="form-control rounded-3">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Full Name</label>
                        <input type="text" name="fullname" class="form-control rounded-pill"
                               value="<?= esc($user['fullname']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Phone Number</label>
                        <input type="text" name="contact" class="form-control rounded-pill"
                               value="<?= esc($user['contact']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold small mb-1">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?= esc($user['address']) ?></textarea>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-dark-pill py-2">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-body p-4 text-center">
                <h4 class="fw-bold mb-4">Update Password</h4>

                <form action="<?= base_url('car-owner/profile/change-password') ?>" method="post">
                    <?= csrf_field() ?>

                    <input type="password" name="current_password" class="form-control rounded-pill mb-3 text-center" placeholder="Current Password" required>
                    <input type="password" name="new_password" class="form-control rounded-pill mb-3 text-center" placeholder="New Password" required>
                    <input type="password" name="confirm_password" class="form-control rounded-pill mb-4 text-center" placeholder="Confirm New Password" required>

                    <div class="d-grid">
                        <button class="btn btn-dark-pill py-2">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php if (session()->getFlashdata('success')) : ?>
    Swal.fire({ icon:'success', title:'Success', text:'<?= session()->getFlashdata('success') ?>', confirmButtonColor: '#161920' });
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    Swal.fire({ icon:'error', title:'Error', text:'<?= session()->getFlashdata('error') ?>', confirmButtonColor: '#161920' });
<?php endif; ?>
</script>

<?php echo view('CarOwner/layouts/footer'); ?>