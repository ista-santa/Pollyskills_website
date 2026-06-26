<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fa-solid fa-paper-plane me-2"></i>Apply for <?php echo htmlspecialchars($data['vacancy']->job_title); ?></h4>
                </div>
                <div class="card-body p-4">
                    <?php flash('vacancy_message'); ?>

                    <!-- Vacancy Summary -->
                    <div class="alert alert-info mb-4">
                        <h6 class="fw-bold mb-2">Position Summary</h6>
                        <p class="mb-1"><strong>Company:</strong> <?php echo htmlspecialchars($data['vacancy']->company_name); ?></p>
                        <p class="mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($data['vacancy']->work_location); ?></p>
                        <p class="mb-1"><strong>Employment Type:</strong> <?php echo ucfirst(str_replace('_', ' ', $data['vacancy']->employment_type)); ?></p>
                        <p class="mb-0"><strong>Deadline:</strong> <?php echo date('F d, Y', strtotime($data['vacancy']->application_deadline)); ?></p>
                    </div>

                    <form action="<?php echo URLROOT; ?>/vacancy/apply/<?php echo $data['vacancy']->id; ?>" method="POST" enctype="multipart/form-data">
                        <!-- Cover Letter -->
                        <div class="mb-4">
                            <label for="cover_letter" class="form-label fw-bold">Cover Letter</label>
                            <textarea name="cover_letter" class="form-control" rows="6" 
                                      placeholder="Tell us why you're interested in this position and why you'd be a great fit..."></textarea>
                        </div>

                        <!-- Expected Salary -->
                        <div class="mb-4">
                            <label for="expected_salary" class="form-label fw-bold">Expected Salary (Optional)</label>
                            <input type="text" name="expected_salary" class="form-control" 
                                   placeholder="e.g. RWF 500,000 - 700,000/month">
                        </div>

                        <!-- Availability Date -->
                        <div class="mb-4">
                            <label for="availability_date" class="form-label fw-bold">When can you start?</label>
                            <input type="date" name="availability_date" class="form-control">
                        </div>

                        <!-- Required Documents Upload -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Required Documents</label>
                            <div class="alert alert-warning">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                Please ensure you have the following documents ready:
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">CV/Resume</label>
                                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">National ID</label>
                                    <input type="file" name="national_id" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Degree Certificate</label>
                                    <input type="file" name="degree" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Diploma</label>
                                    <input type="file" name="diploma" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Certificates</label>
                                    <input type="file" name="certificates" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Portfolio</label>
                                    <input type="file" name="portfolio" class="form-control" accept=".pdf,.zip,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Recommendation Letter</label>
                                    <input type="file" name="recommendation_letter" class="form-control" accept=".pdf,.doc,.docx">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Passport Photo</label>
                                    <input type="file" name="passport_photo" class="form-control" accept=".jpg,.jpeg,.png">
                                </div>
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I confirm that all information provided is accurate and I consent to the processing of my personal data for recruitment purposes.
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fa-solid fa-paper-plane me-2"></i>Submit Application
                            </button>
                            <a href="<?php echo URLROOT; ?>/vacancy/show/<?php echo $data['vacancy']->id; ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
