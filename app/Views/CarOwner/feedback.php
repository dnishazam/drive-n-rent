<?= view('CarOwner/layouts/header'); ?>

<?php
    // Logic to calculate totals from the existing $feedbacks array
    $totalReviews = count($feedbacks);
    $averageRating = 0;
    if ($totalReviews > 0) {
        $sumRatings = array_sum(array_column($feedbacks, 'rating'));
        $averageRating = number_format($sumRatings / $totalReviews, 1);
    }
?>

<div class="container-fluid py-4" x-data="{ replyBox: null }">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Customer Feedback</h2>
            <p class="text-muted small">Manage and respond to renter experiences</p>
        </div>
        <a href="<?= base_url('car-owner/dashboard'); ?>" class="btn btn-outline-secondary shadow-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 20px;">
                <h6 class="text-muted text-uppercase small fw-bold">Average Rating</h6>
                <h2 class="fw-bold text-primary mb-0"><?= $averageRating ?> <span class="text-warning fs-4">★</span></h2>
                <small class="text-muted">Out of 5.0 stars</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 20px;">
                <h6 class="text-muted text-uppercase small fw-bold">Total Reviews</h6>
                <h2 class="fw-bold text-dark mb-0"><?= $totalReviews ?></h2>
                <small class="text-muted">Verified renter feedbacks</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 20px;">
                <h6 class="text-muted text-uppercase small fw-bold">Response Rate</h6>
                <?php 
                    $repliedCount = count(array_filter(array_column($feedbacks, 'admin_reply')));
                    $rate = ($totalReviews > 0) ? round(($repliedCount / $totalReviews) * 100) : 0;
                ?>
                <h2 class="fw-bold text-success mb-0"><?= $rate ?>%</h2>
                <small class="text-muted"><?= $repliedCount ?> out of <?= $totalReviews ?> replied</small>
            </div>
        </div>
    </div>

    <div class="card feedback-main-card border-0 shadow-sm">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0"><i class="fas fa-comments me-2"></i>All Reviews from Renters</h5>
        </div>
        <div class="card-body bg-light">
            <?php if (!empty($feedbacks)): ?>
                <div class="row">
                    <?php foreach ($feedbacks as $f): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm feedback-item-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="fw-bold mb-0 text-primary"><?= esc($f['renter_name'] ?? 'Anonymous'); ?></h6>
                                            <small class="text-muted">
                                                <i class="fas fa-car me-1"></i> <?= esc($f['car_name']); ?>
                                            </small>
                                        </div>
                                        <div class="text-warning rating-stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?= ($i <= $f['rating']) ? 'fas' : 'far'; ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    
                                    <p class="card-text feedback-text text-secondary fst-italic">
                                        "<?= esc($f['comment']); ?>"
                                    </p>
                                    
                                    <hr class="my-2 opacity-25">
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted small">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?= date('M d, Y', strtotime($f['created_at'])); ?>
                                        </small>
                                        <?php if(!empty($f['admin_reply'])): ?>
                                            <span class="badge bg-success rounded-pill px-2">Replied</span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($f['admin_reply'])): ?>
                                        <div class="reply-bubble p-3 rounded mb-2">
                                            <p class="text-primary fw-bold mb-1">You:</p>
                                            <p class="text-secondary mb-0"><?= esc($f['admin_reply']); ?></p>
                                        </div>
                                    <?php else: ?>
                                        <button @click="replyBox = <?= $f['id'] ?>" 
                                                class="btn btn-sm btn-outline-primary rounded-pill mb-2">
                                            Reply
                                        </button>

                                        <div x-show="replyBox === <?= $f['id'] ?>" x-transition class="mt-2">
                                            <form action="<?= base_url('car-owner/feedback/reply'); ?>" method="POST">
                                                <input type="hidden" name="feedback_id" value="<?= $f['id']; ?>">
                                                <textarea name="admin_reply" class="form-control feedback-textarea mb-2" placeholder="Write your reply..." required></textarea>
                                                <div class="d-flex gap-2">
                                                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Send</button>
                                                    <button type="button" @click="replyBox = null" class="btn btn-secondary btn-sm rounded-pill px-3">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-feedback text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/1376/1376786.png" alt="No data" class="empty-icon">
                    <h5 class="mt-3 text-muted">No feedback yet</h5>
                    <p class="text-muted">When customers rate your cars, their reviews will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= view('CarOwner/layouts/footer'); ?>