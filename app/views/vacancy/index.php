<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="text-center mb-5">
                <h1 class="fw-bold display-5">Job Vacancies</h1>
                <p class="lead text-muted">Find your next career opportunity with POLYSKILLS</p>
            </div>

            <!-- Search and Filter -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="<?php echo URLROOT; ?>/vacancy/index" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search by job title or company...">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach($data['categories'] as $category) : ?>
                                    <option value="<?php echo $category->id; ?>"><?php echo htmlspecialchars($category->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="location" class="form-select">
                                <option value="">All Locations</option>
                                <option value="Kigali">Kigali</option>
                                <option value="Northern Province">Northern Province</option>
                                <option value="Southern Province">Southern Province</option>
                                <option value="Eastern Province">Eastern Province</option>
                                <option value="Western Province">Western Province</option>
                                <option value="Remote">Remote</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa-solid fa-search me-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php flash('vacancy_message'); ?>

            <!-- Vacancies Grid -->
            <?php if(empty($data['vacancies'])) : ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-briefcase fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted">No vacancies available at the moment</h3>
                    <p class="text-muted">Check back later for new opportunities</p>
                </div>
            <?php else : ?>
                <div class="row g-4">
                    <?php foreach($data['vacancies'] as $vacancy) : ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 shadow-sm vacancy-card">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($vacancy->category_name); ?></span>
                                        <small class="text-muted">
                                            <i class="fa-solid fa-clock me-1"></i><?php echo date('M d', strtotime($vacancy->posted_date)); ?>
                                        </small>
                                    </div>
                                    
                                    <h5 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($vacancy->job_title); ?></h5>
                                    <p class="text-muted mb-2"><i class="fa-solid fa-building me-2"></i><?php echo htmlspecialchars($vacancy->company_name); ?></p>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-info me-1">
                                            <i class="fa-solid fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($vacancy->work_location); ?>
                                        </span>
                                        <span class="badge bg-secondary">
                                            <i class="fa-solid fa-user-tie me-1"></i><?php echo ucfirst(str_replace('_', ' ', $vacancy->employment_type)); ?>
                                        </span>
                                    </div>
                                    
                                    <p class="card-text text-muted small mb-3">
                                        <?php echo substr(htmlspecialchars($vacancy->job_description), 0, 120) . '...'; ?>
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">
                                            <i class="fa-solid fa-users me-1"></i><?php echo $vacancy->number_of_positions; ?> position(s)
                                        </small>
                                        <small class="text-danger fw-bold">
                                            <i class="fa-solid fa-calendar-alt me-1"></i>Deadline: <?php echo date('M d, Y', strtotime($vacancy->application_deadline)); ?>
                                        </small>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="<?php echo URLROOT; ?>/vacancy/show/<?php echo $vacancy->id; ?>" class="btn btn-outline-primary">
                                            <i class="fa-solid fa-eye me-2"></i>View Details
                                        </a>
                                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role_id'] == 6) : ?>
                                            <a href="<?php echo URLROOT; ?>/vacancy/apply/<?php echo $vacancy->id; ?>" class="btn btn-primary">
                                                <i class="fa-solid fa-paper-plane me-2"></i>Apply Now
                                            </a>
                                        <?php elseif(!isset($_SESSION['user_id'])) : ?>
                                            <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-primary">
                                                <i class="fa-solid fa-sign-in-alt me-2"></i>Login to Apply
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
