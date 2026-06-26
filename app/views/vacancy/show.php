<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <a href="<?php echo URLROOT; ?>/vacancy/index" class="btn btn-outline-secondary mb-4">
                <i class="fa-solid fa-arrow-left me-2"></i>Back to Vacancies
            </a>

            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <!-- Header -->
                    <div class="row mb-4">
                        <div class="col-lg-8">
                            <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($data['vacancy']->job_title); ?></h1>
                            <p class="text-muted mb-2">
                                <i class="fa-solid fa-building me-2"></i><?php echo htmlspecialchars($data['vacancy']->company_name); ?>
                                <span class="mx-2">|</span>
                                <i class="fa-solid fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($data['vacancy']->work_location); ?>
                            </p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2"><?php echo htmlspecialchars($data['vacancy']->category_name); ?></span>
                                <span class="badge bg-info me-2">
                                    <i class="fa-solid fa-user-tie me-1"></i><?php echo ucfirst(str_replace('_', ' ', $data['vacancy']->employment_type)); ?>
                                </span>
                                <span class="badge bg-secondary">
                                    <i class="fa-solid fa-users me-1"></i><?php echo $data['vacancy']->number_of_positions; ?> position(s)
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="alert alert-warning">
                                <strong><i class="fa-solid fa-calendar-alt me-2"></i>Application Deadline:</strong><br>
                                <?php echo date('F d, Y', strtotime($data['vacancy']->application_deadline)); ?>
                            </div>
                            <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role_id'] == 6) : ?>
                                <a href="<?php echo URLROOT; ?>/vacancy/apply/<?php echo $data['vacancy']->id; ?>" class="btn btn-primary btn-lg w-100">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Apply Now
                                </a>
                            <?php elseif(!isset($_SESSION['user_id'])) : ?>
                                <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-primary btn-lg w-100">
                                    <i class="fa-solid fa-sign-in-alt me-2"></i>Login to Apply
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Job Description -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-file-alt me-2"></i>Job Description</h4>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($data['vacancy']->job_description)); ?></p>
                    </div>

                    <?php if($data['vacancy']->responsibilities) : ?>
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-tasks me-2"></i>Responsibilities</h4>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($data['vacancy']->responsibilities)); ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if($data['vacancy']->qualifications) : ?>
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-graduation-cap me-2"></i>Qualifications</h4>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($data['vacancy']->qualifications)); ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if($data['vacancy']->benefits) : ?>
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-gift me-2"></i>Benefits</h4>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($data['vacancy']->benefits)); ?></p>
                    </div>
                    <?php endif; ?>

                    <hr class="my-4">

                    <!-- Job Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">Job Details</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>Employment Type:</strong>
                                    <span class="badge bg-info ms-2"><?php echo ucfirst(str_replace('_', ' ', $data['vacancy']->employment_type)); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Number of Positions:</strong>
                                    <span class="ms-2"><?php echo $data['vacancy']->number_of_positions; ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Work Location:</strong>
                                    <span class="ms-2"><?php echo htmlspecialchars($data['vacancy']->work_location); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Salary:</strong>
                                    <span class="ms-2"><?php echo $data['vacancy']->salary ? htmlspecialchars($data['vacancy']->salary) : 'Not specified'; ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Application Deadline:</strong>
                                    <span class="ms-2 text-danger"><?php echo date('F d, Y', strtotime($data['vacancy']->application_deadline)); ?></span>
                                </li>
                                <?php if($data['vacancy']->expected_start_date) : ?>
                                <li class="mb-2">
                                    <strong>Expected Start Date:</strong>
                                    <span class="ms-2"><?php echo date('F d, Y', strtotime($data['vacancy']->expected_start_date)); ?></span>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">Company Information</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>Company:</strong>
                                    <span class="ms-2"><?php echo htmlspecialchars($data['vacancy']->company_name); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Contact Person:</strong>
                                    <span class="ms-2"><?php echo htmlspecialchars($data['vacancy']->contact_person); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Email:</strong>
                                    <span class="ms-2"><?php echo htmlspecialchars($data['vacancy']->employer_email); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Posted Date:</strong>
                                    <span class="ms-2"><?php echo date('F d, Y', strtotime($data['vacancy']->posted_date)); ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Application Methods -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-paper-plane me-2"></i>How to Apply</h4>
                        <div class="row">
                            <?php if($data['vacancy']->application_method_email) : ?>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold"><i class="fa-solid fa-envelope me-2 text-primary"></i>Email</h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->application_method_email); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if($data['vacancy']->application_method_whatsapp) : ?>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold"><i class="fa-brands fa-whatsapp me-2 text-success"></i>WhatsApp</h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->application_method_whatsapp); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if($data['vacancy']->application_method_website) : ?>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold"><i class="fa-solid fa-globe me-2 text-info"></i>Website</h6>
                                        <a href="<?php echo htmlspecialchars($data['vacancy']->application_method_website); ?>" target="_blank" class="text-decoration-none">
                                            <?php echo htmlspecialchars($data['vacancy']->application_method_website); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if($data['vacancy']->application_method_office) : ?>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold"><i class="fa-solid fa-building me-2 text-secondary"></i>Physical Office</h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->application_method_office); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Required Documents -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-file-upload me-2"></i>Required Documents</h4>
                        <div class="row">
                            <?php if(!empty($data['required_docs'])) : ?>
                                <?php foreach($data['required_docs'] as $doc) : ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="alert alert-secondary py-2">
                                            <i class="fa-solid fa-check-circle me-2"></i>
                                            <?php echo ucfirst(str_replace('_', ' ', $doc->document_type)); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p class="text-muted">No specific documents required</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Apply Button (Mobile) -->
                    <div class="d-lg-none">
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role_id'] == 6) : ?>
                            <a href="<?php echo URLROOT; ?>/vacancy/apply/<?php echo $data['vacancy']->id; ?>" class="btn btn-primary btn-lg w-100">
                                <i class="fa-solid fa-paper-plane me-2"></i>Apply Now
                            </a>
                        <?php elseif(!isset($_SESSION['user_id'])) : ?>
                            <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-primary btn-lg w-100">
                                <i class="fa-solid fa-sign-in-alt me-2"></i>Login to Apply
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
