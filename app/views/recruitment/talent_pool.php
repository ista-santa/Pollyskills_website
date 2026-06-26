<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="container py-5 my-5">
    <h1 class="display-5 fw-bold mb-4">Talent Pool</h1>
    <p class="text-muted mb-5">Browse our verified candidates. To submit a hiring request, please log in as an Employer.</p>

    <div class="row g-4">
        <?php if(empty($data['talents'])) : ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-user-slash fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No candidates available in the pool right now.</h4>
            </div>
        <?php else: ?>
            <?php foreach($data['talents'] as $talent) : ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <!-- Placeholder avatar -->
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($talent->first_name . ' ' . $talent->last_name); ?>&background=random" class="rounded-circle mb-3" width="80" alt="Avatar">
                            <h5 class="fw-bold"><?php echo htmlspecialchars($talent->first_name . ' ' . $talent->last_name); ?></h5>
                            <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($talent->category ?? 'General'); ?></span>
                            <p class="small text-muted mb-3">
                                <strong>Skills:</strong> <?php echo htmlspecialchars($talent->skills ?? 'Not specified'); ?>
                            </p>
                            <?php if(isLoggedIn() && $_SESSION['user_role_id'] == 7) : ?>
                                <button class="btn btn-sm btn-outline-success w-100">Request Interview</button>
                            <?php else: ?>
                                <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-sm btn-light w-100 text-muted">Login as Employer to Hire</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
