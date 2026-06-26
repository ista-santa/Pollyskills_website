<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="fa-solid fa-file-alt me-2"></i>Review Job Vacancy</h2>
                <a href="<?php echo URLROOT; ?>/vacancy/manage" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Back to List
                </a>
            </div>

            <?php flash('vacancy_message'); ?>

            <div class="row">
                <!-- Vacancy Details -->
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Vacancy Details</h5>
                            <span class="badge bg-light text-dark">
                                <?php echo ucfirst(str_replace('_', ' ', $data['vacancy']->status)); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Job Title:</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->job_title); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Company:</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->company_name); ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Category:</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->category_name); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Employment Type:</label>
                                    <p class="mb-0"><?php echo ucfirst(str_replace('_', ' ', $data['vacancy']->employment_type)); ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Number of Positions:</label>
                                    <p class="mb-0"><?php echo $data['vacancy']->number_of_positions; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Work Location:</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->work_location); ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Salary:</label>
                                    <p class="mb-0"><?php echo $data['vacancy']->salary ? htmlspecialchars($data['vacancy']->salary) : 'Not specified'; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Application Deadline:</label>
                                    <p class="mb-0"><?php echo date('M d, Y', strtotime($data['vacancy']->application_deadline)); ?></p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Job Description:</label>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->job_description)); ?></p>
                            </div>

                            <?php if($data['vacancy']->responsibilities) : ?>
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Responsibilities:</label>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->responsibilities)); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($data['vacancy']->qualifications) : ?>
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Qualifications:</label>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->qualifications)); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($data['vacancy']->benefits) : ?>
                            <div class="mb-3">
                                <label class="fw-bold text-muted">Benefits:</label>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->benefits)); ?></p>
                            </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Application Methods:</label>
                                <div class="mt-2">
                                    <?php if($data['vacancy']->application_method_email) : ?>
                                        <div><i class="fa-solid fa-envelope me-2 text-primary"></i><?php echo htmlspecialchars($data['vacancy']->application_method_email); ?></div>
                                    <?php endif; ?>
                                    <?php if($data['vacancy']->application_method_whatsapp) : ?>
                                        <div><i class="fa-brands fa-whatsapp me-2 text-success"></i><?php echo htmlspecialchars($data['vacancy']->application_method_whatsapp); ?></div>
                                    <?php endif; ?>
                                    <?php if($data['vacancy']->application_method_website) : ?>
                                        <div><i class="fa-solid fa-globe me-2 text-info"></i><?php echo htmlspecialchars($data['vacancy']->application_method_website); ?></div>
                                    <?php endif; ?>
                                    <?php if($data['vacancy']->application_method_office) : ?>
                                        <div><i class="fa-solid fa-building me-2 text-secondary"></i><?php echo htmlspecialchars($data['vacancy']->application_method_office); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Required Documents:</label>
                                <div class="mt-2">
                                    <?php if(!empty($data['required_docs'])) : ?>
                                        <?php foreach($data['required_docs'] as $doc) : ?>
                                            <span class="badge bg-secondary me-1 mb-1">
                                                <?php echo ucfirst(str_replace('_', ' ', $doc->document_type)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <p class="text-muted mb-0">No specific documents required</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Posted Date:</label>
                                    <p class="mb-0"><?php echo date('M d, Y H:i', strtotime($data['vacancy']->created_at)); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-muted">Contact Person:</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($data['vacancy']->contact_person); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Comments</h5>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($data['comments'])) : ?>
                                <div class="mb-3">
                                    <?php foreach($data['comments'] as $comment) : ?>
                                        <div class="card mb-2 <?php echo $comment->is_internal ? 'bg-light' : ''; ?>">
                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between">
                                                    <strong><?php echo htmlspecialchars($comment->first_name . ' ' . $comment->last_name); ?></strong>
                                                    <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($comment->created_at)); ?></small>
                                                </div>
                                                <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($comment->comment)); ?></p>
                                                <?php if($comment->is_internal) : ?>
                                                    <span class="badge bg-warning text-dark mt-2">Internal Note</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <p class="text-muted mb-0">No comments yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Action Panel -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Take Action</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo URLROOT; ?>/vacancy/review/<?php echo $data['vacancy']->id; ?>" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Action:</label>
                                    <select name="action" class="form-select" required>
                                        <option value="">Select action</option>
                                        <option value="approve">Approve Vacancy</option>
                                        <option value="reject">Reject Vacancy</option>
                                        <option value="request_modification">Request Modification</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Reason/Comments:</label>
                                    <textarea name="reason" class="form-control" rows="4" 
                                              placeholder="Provide reason for rejection or modification request details..."></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Add Comment (Optional):</label>
                                    <textarea name="comment" class="form-control" rows="3" 
                                              placeholder="Add a general comment about this vacancy..."></textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-check me-2"></i>Submit Decision
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Employer Info -->
                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Employer Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Company:</strong> <?php echo htmlspecialchars($data['vacancy']->company_name); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($data['vacancy']->contact_person); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($data['vacancy']->employer_email); ?></p>
                            <a href="mailto:<?php echo htmlspecialchars($data['vacancy']->employer_email); ?>" class="btn btn-sm btn-outline-primary w-100">
                                <i class="fa-solid fa-envelope me-2"></i>Contact Employer
                            </a>
                        </div>
                    </div>

                    <?php if($data['vacancy']->rejection_reason) : ?>
                    <div class="card shadow-sm mt-4 border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">Rejection Reason</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->rejection_reason)); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($data['vacancy']->modification_request) : ?>
                    <div class="card shadow-sm mt-4 border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">Modification Request</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['vacancy']->modification_request)); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
