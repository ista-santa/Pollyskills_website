<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container mt-5">
    <?php flash('manager_msg'); ?>
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold"><i class="fa-solid fa-users-gear me-2 text-primary"></i> Training Manager Dashboard</h2>
            <p class="text-muted">Manage trainers, approve registrations, and oversee courses.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold mb-0">Registered Trainers</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered On</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['trainers'] as $trainer) : ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                            <?php echo strtoupper(substr($trainer->first_name, 0, 1) . substr($trainer->last_name, 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($trainer->first_name . ' ' . $trainer->last_name); ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($trainer->email); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($trainer->created_at)); ?></td>
                                <td>
                                    <?php if($trainer->approval_status == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif($trainer->approval_status == 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php elseif($trainer->approval_status == 'suspended'): ?>
                                        <span class="badge bg-secondary">Suspended</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?php if($trainer->approval_status != 'approved'): ?>
                                            <form action="<?php echo URLROOT; ?>/trainingManager/approve/<?php echo $trainer->trainer_id; ?>" method="post">
                                                <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i></button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if($trainer->approval_status != 'rejected'): ?>
                                            <form action="<?php echo URLROOT; ?>/trainingManager/reject/<?php echo $trainer->trainer_id; ?>" method="post">
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i></button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if($trainer->approval_status == 'approved'): ?>
                                            <form action="<?php echo URLROOT; ?>/trainingManager/suspend/<?php echo $trainer->trainer_id; ?>" method="post">
                                                <button type="submit" class="btn btn-sm btn-warning"><i class="fa-solid fa-ban"></i></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($data['trainers'])): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No trainers found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
