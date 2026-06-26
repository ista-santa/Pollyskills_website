<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fa-solid fa-edit me-2"></i>Edit Job Vacancy</h4>
                </div>
                <div class="card-body p-4">
                    <?php flash('vacancy_message'); ?>
                    
                    <form action="<?php echo URLROOT; ?>/vacancy/edit/<?php echo $data['vacancy_id']; ?>" method="POST">
                        <!-- Job Title -->
                        <div class="mb-3">
                            <label for="job_title" class="form-label fw-bold">Job Title <span class="text-danger">*</span></label>
                            <input type="text" name="job_title" class="form-control <?php echo (!empty($data['job_title_err'])) ? 'is-invalid' : ''; ?>" 
                                   value="<?php echo $data['job_title']; ?>" placeholder="e.g. Senior Software Developer">
                            <div class="invalid-feedback"><?php echo $data['job_title_err']; ?></div>
                        </div>

                        <!-- Job Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-bold">Job Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select <?php echo (!empty($data['category_id_err'])) ? 'is-invalid' : ''; ?>">
                                <option value="">Select a category</option>
                                <?php foreach($data['categories'] as $category) : ?>
                                    <option value="<?php echo $category->id; ?>" <?php echo ($data['category_id'] == $category->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?php echo $data['category_id_err']; ?></div>
                        </div>

                        <!-- Job Description -->
                        <div class="mb-3">
                            <label for="job_description" class="form-label fw-bold">Job Description <span class="text-danger">*</span></label>
                            <textarea name="job_description" class="form-control <?php echo (!empty($data['job_description_err'])) ? 'is-invalid' : ''; ?>" 
                                      rows="5" placeholder="Provide a detailed description of the job role"><?php echo $data['job_description']; ?></textarea>
                            <div class="invalid-feedback"><?php echo $data['job_description_err']; ?></div>
                        </div>

                        <!-- Responsibilities -->
                        <div class="mb-3">
                            <label for="responsibilities" class="form-label fw-bold">Responsibilities</label>
                            <textarea name="responsibilities" class="form-control" rows="4" 
                                      placeholder="List the key responsibilities for this role"><?php echo $data['responsibilities']; ?></textarea>
                        </div>

                        <!-- Qualifications -->
                        <div class="mb-3">
                            <label for="qualifications" class="form-label fw-bold">Qualifications</label>
                            <textarea name="qualifications" class="form-control" rows="4" 
                                      placeholder="Required education, skills, and experience"><?php echo $data['qualifications']; ?></textarea>
                        </div>

                        <!-- Benefits -->
                        <div class="mb-3">
                            <label for="benefits" class="form-label fw-bold">Benefits</label>
                            <textarea name="benefits" class="form-control" rows="3" 
                                      placeholder="List the benefits offered (e.g., health insurance, paid leave, etc.)"><?php echo $data['benefits']; ?></textarea>
                        </div>

                        <div class="row">
                            <!-- Number of Positions -->
                            <div class="col-md-6 mb-3">
                                <label for="number_of_positions" class="form-label fw-bold">Number of Positions <span class="text-danger">*</span></label>
                                <input type="number" name="number_of_positions" class="form-control <?php echo (!empty($data['number_of_positions_err'])) ? 'is-invalid' : ''; ?>" 
                                       value="<?php echo $data['number_of_positions']; ?>" min="1">
                                <div class="invalid-feedback"><?php echo $data['number_of_positions_err']; ?></div>
                            </div>

                            <!-- Employment Type -->
                            <div class="col-md-6 mb-3">
                                <label for="employment_type" class="form-label fw-bold">Employment Type <span class="text-danger">*</span></label>
                                <select name="employment_type" class="form-select <?php echo (!empty($data['employment_type_err'])) ? 'is-invalid' : ''; ?>">
                                    <option value="">Select type</option>
                                    <option value="full_time" <?php echo ($data['employment_type'] == 'full_time') ? 'selected' : ''; ?>>Full-Time</option>
                                    <option value="part_time" <?php echo ($data['employment_type'] == 'part_time') ? 'selected' : ''; ?>>Part-Time</option>
                                    <option value="contract" <?php echo ($data['employment_type'] == 'contract') ? 'selected' : ''; ?>>Contract</option>
                                    <option value="internship" <?php echo ($data['employment_type'] == 'internship') ? 'selected' : ''; ?>>Internship</option>
                                    <option value="temporary" <?php echo ($data['employment_type'] == 'temporary') ? 'selected' : ''; ?>>Temporary</option>
                                </select>
                                <div class="invalid-feedback"><?php echo $data['employment_type_err']; ?></div>
                            </div>
                        </div>

                        <!-- Work Location -->
                        <div class="mb-3">
                            <label for="work_location" class="form-label fw-bold">Work Location <span class="text-danger">*</span></label>
                            <input type="text" name="work_location" class="form-control <?php echo (!empty($data['work_location_err'])) ? 'is-invalid' : ''; ?>" 
                                   value="<?php echo $data['work_location']; ?>" placeholder="e.g. Kigali, Rwanda">
                            <div class="invalid-feedback"><?php echo $data['work_location_err']; ?></div>
                        </div>

                        <!-- Salary (Optional) -->
                        <div class="mb-3">
                            <label for="salary" class="form-label fw-bold">Salary (Optional)</label>
                            <input type="text" name="salary" class="form-control" 
                                   value="<?php echo $data['salary']; ?>" placeholder="e.g. RWF 500,000 - 800,000/month">
                        </div>

                        <div class="row">
                            <!-- Application Deadline -->
                            <div class="col-md-6 mb-3">
                                <label for="application_deadline" class="form-label fw-bold">Application Deadline <span class="text-danger">*</span></label>
                                <input type="date" name="application_deadline" class="form-control <?php echo (!empty($data['application_deadline_err'])) ? 'is-invalid' : ''; ?>" 
                                       value="<?php echo $data['application_deadline']; ?>">
                                <div class="invalid-feedback"><?php echo $data['application_deadline_err']; ?></div>
                            </div>

                            <!-- Expected Start Date -->
                            <div class="col-md-6 mb-3">
                                <label for="expected_start_date" class="form-label fw-bold">Expected Start Date</label>
                                <input type="date" name="expected_start_date" class="form-control" 
                                       value="<?php echo $data['expected_start_date']; ?>">
                            </div>
                        </div>

                        <!-- Application Methods -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Application Method</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="small text-muted">Email</label>
                                    <input type="email" name="application_method_email" class="form-control" 
                                           value="<?php echo $data['application_method_email']; ?>" placeholder="email@example.com">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="small text-muted">WhatsApp</label>
                                    <input type="text" name="application_method_whatsapp" class="form-control" 
                                           value="<?php echo $data['application_method_whatsapp']; ?>" placeholder="+250 788 000 000">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="small text-muted">Website Link</label>
                                    <input type="url" name="application_method_website" class="form-control" 
                                           value="<?php echo $data['application_method_website']; ?>" placeholder="https://company.com/apply">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="small text-muted">Physical Office Address</label>
                                    <input type="text" name="application_method_office" class="form-control" 
                                           value="<?php echo $data['application_method_office']; ?>" placeholder="Office address">
                                </div>
                            </div>
                        </div>

                        <!-- Required Documents -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Required Documents</label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="cv" id="doc_cv" <?php echo in_array('cv', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_cv">CV/Resume</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="national_id" id="doc_nid" <?php echo in_array('national_id', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_nid">National ID</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="degree" id="doc_degree" <?php echo in_array('degree', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_degree">Degree Certificate</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="diploma" id="doc_diploma" <?php echo in_array('diploma', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_diploma">Diploma</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="certificates" id="doc_certs" <?php echo in_array('certificates', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_certs">Certificates</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="portfolio" id="doc_portfolio" <?php echo in_array('portfolio', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_portfolio">Portfolio</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="recommendation_letter" id="doc_rec" <?php echo in_array('recommendation_letter', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_rec">Recommendation Letter</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="cover_letter" id="doc_cover" <?php echo in_array('cover_letter', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_cover">Cover Letter</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="required_documents[]" value="passport_photo" id="doc_photo" <?php echo in_array('passport_photo', $data['required_documents']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="doc_photo">Passport Photo</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg text-dark">
                                <i class="fa-solid fa-save me-2"></i>Update Vacancy
                            </button>
                            <a href="<?php echo URLROOT; ?>/vacancy/myVacancies" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
