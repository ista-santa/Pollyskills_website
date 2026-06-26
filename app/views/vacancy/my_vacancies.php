<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="fa-solid fa-briefcase me-2"></i>My Vacancies</h2>
                <a href="<?php echo URLROOT; ?>/vacancy/create" class="btn btn-primary">
                    <i class="fa-solid fa-plus me-2"></i>Create New Vacancy
                </a>
            </div>

            <?php flash('vacancy_message'); ?>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-warning text-dark mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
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

            <!-- Vacancies Table -->
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <?php if(empty($data['vacancies'])) : ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-briefcase fa-3x text-muted mb-3"></i>
                            <p class="text-muted">You haven't posted any vacancies yet.</p>
                            <a href="<?php echo URLROOT; ?>/vacancy/create" class="btn btn-primary">
                                <i class="fa-solid fa-plus me-2"></i>Create Your First Vacancy
                            </a>
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Applications</th>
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
                                            <td>
                                                <span class="badge bg-primary"><?php echo $vacancy->application_count; ?></span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($vacancy->created_at)); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?php echo URLROOT; ?>/vacancy/show/<?php echo $vacancy->id; ?>" 
                                                       class="btn btn-sm btn-outline-primary" title="View">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>
                                                    <?php if($vacancy->status == 'pending' || $vacancy->status == 'modification_requested') : ?>
                                                        <a href="<?php echo URLROOT; ?>/vacancy/edit/<?php echo $vacancy->id; ?>" 
                                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                                            <i class="fa-solid fa-edit"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <form action="<?php echo URLROOT; ?>/vacancy/delete/<?php echo $vacancy->id; ?>" method="POST" class="d-inline">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this vacancy?')" title="Delete">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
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
