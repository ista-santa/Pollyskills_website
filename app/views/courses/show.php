<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="container py-5 my-5">
    <a href="<?php echo URLROOT; ?>/courses" class="btn btn-light mb-4"><i class="fa-solid fa-arrow-left me-2"></i>Back to Courses</a>
    
    <div class="row">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($data['course']->title); ?></h1>
            <div class="d-flex gap-3 mb-4 text-muted">
                <span><i class="fa-solid fa-tag me-2"></i><?php echo htmlspecialchars($data['course']->category_name ?? 'General'); ?></span>
                <span><i class="fa-solid fa-clock me-2"></i><?php echo htmlspecialchars($data['course']->duration); ?></span>
                <span><i class="fa-solid fa-video me-2"></i><?php echo ucfirst($data['course']->type); ?> Training</span>
            </div>
            
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">About This Course</h4>
                    <p><?php echo nl2br(htmlspecialchars($data['course']->description)); ?></p>
                </div>
            </div>

            <h4 class="fw-bold mb-3">Course Curriculum</h4>
            <?php if(empty($data['modules'])) : ?>
                <p class="text-muted">Modules are currently being updated.</p>
            <?php else : ?>
                <div class="accordion" id="curriculumAccordion">
                    <?php foreach($data['modules'] as $index => $module) : ?>
                        <div class="accordion-item border-0 border-bottom">
                            <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                <button class="accordion-button <?php echo $index != 0 ? 'collapsed' : ''; ?> fw-bold bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>">
                                    <?php echo htmlspecialchars($module->title); ?>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" data-bs-parent="#curriculumAccordion">
                                <div class="accordion-body p-0">
                                    <?php if(!empty($module->chapters)): ?>
                                        <div class="accordion accordion-flush" id="chapterAccordion<?php echo $module->id; ?>">
                                            <?php foreach($module->chapters as $cIndex => $chapter): ?>
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed py-2 text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#chapCollapse<?php echo $chapter->id; ?>">
                                                            <i class="fa-solid fa-folder-open me-2"></i> <?php echo htmlspecialchars($chapter->title); ?>
                                                        </button>
                                                    </h2>
                                                    <div id="chapCollapse<?php echo $chapter->id; ?>" class="accordion-collapse collapse" data-bs-parent="#chapterAccordion<?php echo $module->id; ?>">
                                                        <div class="accordion-body p-2 bg-white">
                                                            <ul class="list-group list-group-flush">
                                                                <?php if(!empty($chapter->lessons)): ?>
                                                                    <?php foreach($chapter->lessons as $lesson): ?>
                                                                        <li class="list-group-item d-flex justify-content-between align-items-center small border-0 border-bottom">
                                                                            <span><i class="fa-solid fa-circle-play text-muted me-2"></i> <?php echo htmlspecialchars($lesson->title); ?></span>
                                                                            <span class="badge bg-secondary rounded-pill"><i class="fa-solid fa-lock"></i></span>
                                                                        </li>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <li class="list-group-item small text-muted border-0">No lessons available.</li>
                                                                <?php endif; ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-3 text-muted small">No chapters found for this module.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="card shadow-lg border-0 sticky-top" style="top: 100px;">
                <img src="<?php echo !empty($data['course']->thumbnail) ? htmlspecialchars($data['course']->thumbnail) : 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'; ?>" alt="<?php echo htmlspecialchars($data['course']->title); ?>" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-3 text-center">RWF <?php echo number_format($data['course']->fee, 0); ?></h2>
                    
                    <?php if(isLoggedIn()) : ?>
                        <a href="#" class="btn btn-primary btn-lg w-100 mb-3">Enroll Now</a>
                    <?php else : ?>
                        <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-primary btn-lg w-100 mb-3">Login to Enroll</a>
                    <?php endif; ?>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i> <strong>Instructor:</strong> <?php echo htmlspecialchars($data['course']->first_name . ' ' . $data['course']->last_name); ?></li>
                        <li class="mb-2"><i class="fa-solid fa-infinity text-primary me-2"></i> Full lifetime access</li>
                        <li><i class="fa-solid fa-mobile-screen text-primary me-2"></i> Access on mobile and TV</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
