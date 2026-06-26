<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container mt-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4 p-5">
                <i class="fa-solid fa-hourglass-half fa-4x text-warning mb-4"></i>
                <h2 class="fw-bold mb-3">Account Pending Approval</h2>
                <p class="text-muted">Your Trainer account has been registered successfully, but it is currently pending review by the Training Manager.</p>
                <p class="text-muted mb-4">You will receive an email notification once your account has been approved. If you have any questions, please contact support.</p>
                
                <a href="<?php echo URLROOT; ?>/users/logout" class="btn btn-outline-danger">Log Out</a>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
