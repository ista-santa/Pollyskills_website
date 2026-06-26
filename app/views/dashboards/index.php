<?php require APPROOT . '/views/inc/header.php'; ?>

<h1>Welcome back, <?php echo $_SESSION['user_name']; ?>!</h1>
<p>You are logged in to the dashboard.</p>
<p>Your Role ID is: <strong><?php echo $data['role_id']; ?></strong></p>

<!-- Based on role ID, we can display different cards -->
<div class="row mt-4">
    <?php if($data['role_id'] == 1) : // Super Admin ?>
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Admin Tools</div>
                <div class="card-body">
                    <h5 class="card-title">Manage Users</h5>
                    <p class="card-text">View and edit all users.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if($data['role_id'] == 3) : // Trainer ?>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Trainer Tools</div>
                <div class="card-body">
                    <h5 class="card-title">My Courses</h5>
                    <p class="card-text">Manage your uploaded courses.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($data['role_id'] == 4 || $data['role_id'] == 5) : // Trainee ?>
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="card-title fw-bold">My Learning Progress</h5>
                </div>
                <div class="card-body">
                    <?php if(empty($data['enrolled_courses'])) : ?>
                        <div class="text-center py-4">
                            <p class="text-muted">You are not enrolled in any courses yet.</p>
                            <a href="<?php echo URLROOT; ?>/courses" class="btn btn-outline-primary btn-sm">Browse Courses</a>
                        </div>
                    <?php else : ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($data['enrolled_courses'] as $course) : ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($course->title); ?></h6>
                                        <small class="text-muted">Enrolled: <?php echo date('M d, Y', strtotime($course->enrolled_at)); ?></small>
                                    </div>
                                    <span class="badge bg-<?php echo ($course->enrollment_status == 'active') ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($course->enrollment_status); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Certificates Card -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="card-title fw-bold">My Certificates</h5>
                </div>
                <div class="card-body">
                    <?php if(empty($data['certificates'])) : ?>
                        <p class="text-muted small mb-0">No certificates earned yet.</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach($data['certificates'] as $cert) : ?>
                                <li class="list-group-item px-0">
                                    <i class="fa-solid fa-award text-warning me-2"></i>
                                    <strong class="small"><?php echo htmlspecialchars($cert->course_title); ?></strong><br>
                                    <small class="text-muted border d-inline-block mt-1 px-1 rounded"><?php echo $cert->certificate_number; ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Support Tickets Card -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between">
                    <h5 class="card-title fw-bold">Support Tickets</h5>
                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-plus"></i></a>
                </div>
                <div class="card-body">
                    <?php if(empty($data['tickets'])) : ?>
                        <p class="text-muted small mb-0">No open tickets.</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach($data['tickets'] as $ticket) : ?>
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <span class="small text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($ticket->subject); ?></span>
                                    <span class="badge bg-<?php echo ($ticket->status == 'open') ? 'warning' : 'success'; ?>"><?php echo ucfirst($ticket->status); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if($data['role_id'] == 6) : // Job Seeker ?>
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="card-title fw-bold">My Talent Pool Status</h5>
                </div>
                <div class="card-body">
                    <?php if(!$data['job_profile']) : ?>
                        <div class="alert alert-warning">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i> You have not completed your profile setup.
                            <br><a href="#" class="btn btn-sm btn-warning mt-2">Complete Profile Now</a>
                        </div>
                    <?php elseif(!$data['job_profile']->is_verified) : ?>
                        <div class="alert alert-info">
                            <i class="fa-solid fa-clock me-2"></i> Your profile is pending verification by the admin.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="fa-solid fa-circle-check me-2"></i> Your profile is verified and active in the Talent Pool!
                        </div>
                        <p><strong>Status:</strong> <span class="badge bg-primary"><?php echo ucfirst($data['job_profile']->pool_status); ?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($data['role_id'] == 7) : // Employer ?>
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold">Job Vacancy Management</h5>
                    <a href="<?php echo URLROOT; ?>/vacancy/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Create Vacancy</a>
                </div>
                <div class="card-body">
                    <?php if(!$data['employer_profile']) : ?>
                        <div class="alert alert-warning">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i> Please complete your company profile to post vacancies.
                            <br><a href="#" class="btn btn-sm btn-warning mt-2">Complete Profile Now</a>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="card bg-warning text-dark">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Pending</h6>
                                        <h3><?php echo count(array_filter($data['vacancies'] ?? [], function($v) { return $v->status == 'pending'; })); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Approved</h6>
                                        <h3><?php echo count(array_filter($data['vacancies'] ?? [], function($v) { return $v->status == 'approved'; })); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Rejected</h6>
                                        <h3><?php echo count(array_filter($data['vacancies'] ?? [], function($v) { return $v->status == 'rejected'; })); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Total Applications</h6>
                                        <h3><?php echo array_sum(array_column($data['vacancies'] ?? [], 'application_count')); ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="<?php echo URLROOT; ?>/vacancy/myVacancies" class="btn btn-outline-primary">Manage All Vacancies</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($data['role_id'] == 8) : // Customer Support Officer ?>
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold">Job Vacancy Management</h5>
                    <a href="<?php echo URLROOT; ?>/vacancy/manage" class="btn btn-primary btn-sm"><i class="fa-solid fa-clipboard-list me-1"></i> Manage Vacancies</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Pending Review</h6>
                                    <h3><?php echo $data['vacancy_stats']['pending'] ?? 0; ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Approved</h6>
                                    <h3><?php echo $data['vacancy_stats']['approved'] ?? 0; ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Rejected</h6>
                                    <h3><?php echo $data['vacancy_stats']['rejected'] ?? 0; ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Modification Requested</h6>
                                    <h3><?php echo $data['vacancy_stats']['modification_requested'] ?? 0; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?php echo URLROOT; ?>/vacancy/manage" class="btn btn-outline-primary">Review All Vacancies</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
