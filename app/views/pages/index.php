<?php require APPROOT . '/views/inc/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                <h1 class="hero-title">Empower Your Future with POLYSKILLS</h1>
                <p class="lead text-muted mb-4">Discover premium online and physical training programs, find top-tier talent, and accelerate your career with our all-in-one enterprise platform.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                    <a href="<?php echo URLROOT; ?>/pages/courses" class="btn btn-primary btn-lg">Explore Courses <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-outline-dark btn-lg">Join for Free</a>
                </div>
            </div>
            <div class="col-lg-6 position-relative">
                <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Students Learning in Kigali" class="img-fluid rounded-4 shadow-lg" style="border-radius: 20px;">
                <!-- Floating Card Decoration -->
                <div class="glass-card position-absolute bottom-0 start-0 translate-middle-x d-none d-md-block" style="margin-bottom: 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success rounded-circle p-3 text-white">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Certified Courses</h6>
                            <small class="text-muted">Industry Recognized</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recruitment Banner Section -->
<section class="recruitment-banner py-5" style="background: #ffffff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0 order-2 order-lg-1">
                <img src="<?php echo URLROOT; ?>/public/images/recruit.png" alt="Professional Recruitment" class="img-fluid rounded-4 shadow-lg" style="border-radius: 20px; object-fit: cover;">
            </div>
            <div class="col-lg-7 mb-4 mb-lg-0 order-1 order-lg-2">
                <h1 class="display-5 fw-bold mb-3 text-dark">Find the Right Talent or Your Next Career Opportunity</h1>
                <p class="lead mb-4 text-muted">POLYSKILLS connects qualified professionals with trusted employers across Rwanda. Whether you are hiring skilled talent or searching for your next career opportunity, we help employers find verified candidates and help professionals build successful careers.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                    <?php if(isset($_SESSION['user_id'])) : ?>
                        <?php if($_SESSION['user_role_id'] == 7) : ?>
                            <a href="<?php echo URLROOT; ?>/vacancy/create" class="btn btn-primary btn-lg fw-bold px-4 py-3">
                                <i class="fa-solid fa-briefcase me-2"></i>Hire Professionals
                            </a>
                        <?php else : ?>
                            <a href="<?php echo URLROOT; ?>/vacancy/index" class="btn btn-primary btn-lg fw-bold px-4 py-3">
                                <i class="fa-solid fa-briefcase me-2"></i>View Jobs
                            </a>
                        <?php endif; ?>
                        
                        <?php if($_SESSION['user_role_id'] == 6) : ?>
                            <a href="<?php echo URLROOT; ?>/vacancy/index" class="btn btn-outline-primary btn-lg fw-bold px-4 py-3">
                                <i class="fa-solid fa-user-tie me-2"></i>Get Hired
                            </a>
                        <?php else : ?>
                            <a href="<?php echo URLROOT; ?>/vacancy/index" class="btn btn-outline-primary btn-lg fw-bold px-4 py-3">
                                <i class="fa-solid fa-user-tie me-2"></i>View Jobs
                            </a>
                        <?php endif; ?>
                    <?php else : ?>
                        <a href="<?php echo URLROOT; ?>/users/register?role=employer" class="btn btn-primary btn-lg fw-bold px-4 py-3">
                            <i class="fa-solid fa-briefcase me-2"></i>Hire Professionals
                        </a>
                        <a href="<?php echo URLROOT; ?>/users/register?role=job_seeker" class="btn btn-outline-primary btn-lg fw-bold px-4 py-3">
                            <i class="fa-solid fa-user-tie me-2"></i>Get Hired
                        </a>
                    <?php endif; ?>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 text-primary">
                                <i class="fa-solid fa-handshake"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Trusted Recruitment</h6>
                                <small class="text-muted">We connect employers with verified professionals.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 text-success">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Verified Candidates</h6>
                                <small class="text-muted">All candidates are reviewed and verified before recommendation.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2">
                            <div class="bg-info bg-opacity-10 rounded-circle p-2 text-info">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Career Growth</h6>
                                <small class="text-muted">We help professionals discover meaningful career opportunities.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Courses</h2>
            <p class="text-muted">Upgrade your skills with our top-rated programs.</p>
        </div>
        <div class="row g-4">
            <!-- Course 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card course-card h-100">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Web Development">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-2">Web Development</span>
                        <h5 class="card-title fw-bold">Full-Stack Web Development Bootcamp</h5>
                        <p class="card-text text-muted small">Master HTML, CSS, JavaScript, PHP, and MySQL to build enterprise applications.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-dark">RWF 199,000</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Course 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card course-card h-100">
                    <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Graphic Design">
                    <div class="card-body p-4">
                        <span class="badge bg-danger mb-2">Graphic Design</span>
                        <h5 class="card-title fw-bold">Advanced UI/UX & Graphic Design</h5>
                        <p class="card-text text-muted small">Learn Adobe Creative Suite, Figma, and modern design principles.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-dark">RWF 149,000</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Course 3 -->
            <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
                <div class="card course-card h-100">
                    <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Photography">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-2">Photography</span>
                        <h5 class="card-title fw-bold">Professional Photography & Editing</h5>
                        <p class="card-text text-muted small">Master your DSLR camera and Adobe Lightroom for stunning photos.</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-dark">RWF 129,000</span>
                            <a href="#" class="btn btn-sm btn-outline-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?php echo URLROOT; ?>/courses" class="btn btn-outline-dark">View All Courses</a>
        </div>
    </div>
</section>

<!-- Latest Job Vacancies Section -->
<section class="py-5 my-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Latest Job Vacancies</h2>
            <p class="text-muted">Explore new career opportunities with top employers.</p>
        </div>
        <?php if(!empty($data['latest_vacancies'])) : ?>
            <div class="row g-4">
                <?php foreach($data['latest_vacancies'] as $vacancy) : ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($vacancy->category_name); ?></span>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-clock me-1"></i><?php echo date('M d', strtotime($vacancy->approved_date)); ?>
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
                                    <?php echo substr(htmlspecialchars($vacancy->job_description), 0, 100) . '...'; ?>
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="<?php echo URLROOT; ?>/vacancy/show/<?php echo $vacancy->id; ?>" class="btn btn-outline-primary btn-sm">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="<?php echo URLROOT; ?>/vacancy/index" class="btn btn-primary">View All Vacancies</a>
            </div>
        <?php else : ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-briefcase fa-3x text-muted mb-3"></i>
                <p class="text-muted">No vacancies available at the moment. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
    <div class="container text-center py-5">
        <h2 class="display-5 fw-bold mb-4">Ready to start your journey?</h2>
        <p class="lead mb-5">Join thousands of students and employers already using POLYSKILLS.</p>
        <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-light btn-lg text-primary fw-bold px-5 py-3 rounded-pill shadow-lg">Get Started Today</a>
    </div>
</section>

<?php require APPROOT . '/views/inc/footer.php'; ?>
