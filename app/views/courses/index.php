<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="container py-5 my-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="display-5 fw-bold">Training Programs</h1>
            <p class="text-muted">Explore our extensive catalog of online and physical courses.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <!-- Filter or search can go here -->
        </div>
    </div>

    <div class="row g-4">
        <?php if(empty($data['courses'])) : ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-book-open fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No active courses available right now.</h4>
                <p>Check back soon as our trainers add new content!</p>
            </div>
        <?php else: ?>
            <?php foreach($data['courses'] as $course) : ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card course-card h-100">
                        <img src="<?php echo !empty($course->thumbnail) ? htmlspecialchars($course->thumbnail) : 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo htmlspecialchars($course->title); ?>">
                        <div class="card-body p-4">
                            <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($course->category_name ?? 'General'); ?></span>
                            <span class="badge bg-secondary mb-2 ms-1"><?php echo ucfirst($course->type); ?></span>
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($course->title); ?></h5>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($course->description, 0, 100)) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-dark">RWF <?php echo number_format($course->fee, 0); ?></span>
                                <a href="<?php echo URLROOT; ?>/courses/show/<?php echo $course->id; ?>" class="btn btn-sm btn-outline-primary">View Course</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
