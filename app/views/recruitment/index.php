<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="container py-5 my-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold">Recruitment Services</h1>
            <p class="lead text-muted">Connecting Top Talent with Global Employers</p>
            <p>Our intelligent recruitment platform allows employers to submit hiring requests and instantly match with highly qualified, certified professionals from our Talent Pool.</p>
            <div class="mt-4">
                <a href="<?php echo URLROOT; ?>/recruitmentController/talent_pool" class="btn btn-primary btn-lg me-3">Browse Talent Pool</a>
                <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-outline-dark btn-lg">Register as Employer</a>
            </div>
        </div>
        <div class="col-lg-6 mt-5 mt-lg-0">
            <div class="card glass-card p-4 border-0 bg-primary text-white text-center">
                <i class="fa-solid fa-users-viewfinder fa-4x mb-3"></i>
                <h3>Looking for a job?</h3>
                <p>Register as a Job Seeker, complete your profile, get verified, and join our elite Talent Pool.</p>
                <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-light text-primary mt-3">Join Talent Pool</a>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
