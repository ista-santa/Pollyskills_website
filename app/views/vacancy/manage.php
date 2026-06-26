<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="fa-solid fa-clipboard-list me-2"></i>Manage Job Vacancies</h2>
                <a href="<?php echo URLROOT; ?>/dashboards" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-warning text-dark mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending Review</h5>
                            <h2 class="display-4 fw-bold"><?php echo count(array_filter($data['vacancies'], function($v) { return $v->status == 'pending'; })); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Approved</h5>
                            <h2 class="display-4 fw-bold"><?php echo count(array_filter($data['vacancies'], function($v) { return $v->status == 'approved'; })); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Rejected</h5>
                            <h2 class="display-4 fw-bold"><?php echo count(array_filter($data['vacancies'], function($v) { return $v->status == 'rejected'; })); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Modification Requested</h5>
                            <h2 class="display-4 fw-bold"><?php echo count(array_filter($data['vacancies'], function($v) { return $v->status == 'modification_requested'; })); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="<?php echo URLROOT; ?>/vacancy/manage" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search by job title or company..." value="<?php echo $data['search']; ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo ($data['status_filter'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="approved" <?php echo ($data['status_filter'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                <option value="rejected" <?php echo ($data['status_filter'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                                <option value="modification_requested" <?php echo ($data['status_filter'] == 'modification_requested') ? 'selected' : ''; ?>>Modification Requested</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa-solid fa-search me-2"></i>Search
                            </button>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo URLROOT; ?>/vacancy/manage" class="btn btn-outline-secondary w-100">
                                <i class="fa-solid fa-redo me-2"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <?php flash('vacancy_message'); ?>

            <!-- Vacancies Table -->
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <?php if(empty($data['vacancies'])) : ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No vacancies found.</p>
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($data['vacancies'] as $vacancy) : ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($vacancy->job_title); ?></strong><br>
                                                <small class="text-muted"><?php echo $vacancy->number_of_positions; ?> position(s)</small>
                                            </td>
                                            <td><?php echo htmlspecialchars($vacancy->company_name); ?></td>
                                            <td><?php echo htmlspecialchars($vacancy->category_name); ?></td>
                                            <td><?php echo htmlspecialchars($vacancy->work_location); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($vacancy->application_deadline)); ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch($vacancy->status) {
                                                    case 'pending': $statusClass = 'bg-warning text-dark'; break;
                                                    case 'approved': $statusClass = 'bg-success'; break;
                                                    case 'rejected': $statusClass = 'bg-danger'; break;
                                                    case 'modification_requested': $statusClass = 'bg-info'; break;
                                                    default: $statusClass = 'bg-secondary';
                                                }
                                                ?>
                                                <span class="badge <?php echo $statusClass; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $vacancy->status)); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($vacancy->created_at)); ?></td>
                                            <td>
                                                <a href="<?php echo URLROOT; ?>/vacancy/review/<?php echo $vacancy->id; ?>" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fa-solid fa-eye"></i> Review
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
