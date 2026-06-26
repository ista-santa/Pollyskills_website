<footer class="modern-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h4 class="mb-4 text-white"><i class="fa-solid fa-graduation-cap me-2"></i><?php echo SITENAME; ?></h4>
                <p class="mb-4" style="color: #9ca3af;">The ultimate platform combining Learning Management, Training Center Management, HR, and Recruitment into one seamless enterprise solution.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fa-brands fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fa-brands fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fa-brands fa-linkedin fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fa-brands fa-instagram fa-lg"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                <h5 class="footer-heading">Company</h5>
                <a href="<?php echo URLROOT; ?>/pages/about" class="footer-link">About Us</a>
                <a href="#" class="footer-link">Careers</a>
                <a href="#" class="footer-link">Success Stories</a>
                <a href="#" class="footer-link">Blog</a>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                <h5 class="footer-heading">Services</h5>
                <a href="#" class="footer-link">Online Courses</a>
                <a href="#" class="footer-link">Physical Training</a>
                <a href="#" class="footer-link">Recruitment</a>
                <a href="#" class="footer-link">Talent Pool</a>
            </div>
            <div class="col-lg-4">
                <h5 class="footer-heading">Contact Info</h5>
                <ul class="list-unstyled" style="color: #9ca3af;">
                    <li class="mb-2"><i class="fa-solid fa-location-dot me-2"></i> KN 87 St, Kigali, Near Okapi Hotel</li>
                    <li class="mb-2"><i class="fa-solid fa-phone me-2"></i> +250 788 279 682</li>
                    <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i> <a href="mailto:pollyskills@gmail.com" class="text-decoration-none" style="color: #9ca3af;">pollyskills@gmail.com</a></li>
                </ul>
            </div>
        </div>
        <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> <?php echo SITENAME; ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <a href="#" class="footer-link d-inline-block me-3">Privacy Policy</a>
                <a href="#" class="footer-link d-inline-block">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Widgets -->
<div class="floating-widgets d-flex flex-column gap-3 position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <!-- AI Assistant Button -->
    <button class="btn btn-dark rounded-circle shadow-lg ai-widget-btn" style="width: 60px; height: 60px;" data-bs-toggle="collapse" data-bs-target="#aiChatWidget">
        <i class="fa-solid fa-robot fa-xl"></i>
    </button>
    <!-- WhatsApp Button -->
    <a href="https://wa.me/250788279682" target="_blank" class="btn btn-success rounded-circle shadow-lg d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
        <i class="fa-brands fa-whatsapp fa-2xl"></i>
    </a>
</div>

<!-- AI Chat Widget Panel -->
<div class="collapse position-fixed bottom-0 end-0 p-3" id="aiChatWidget" style="z-index: 1060; width: 350px; margin-bottom: 80px;">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white rounded-top-4 d-flex justify-content-between align-items-center p-3">
            <h6 class="mb-0"><i class="fa-solid fa-robot me-2"></i> POLYSKILLS AI</h6>
            <button type="button" class="btn-close btn-close-white" data-bs-toggle="collapse" data-bs-target="#aiChatWidget"></button>
        </div>
        <div class="card-body bg-light" style="height: 300px; overflow-y: auto;">
            <div class="d-flex mb-3">
                <div class="bg-white p-3 rounded-3 shadow-sm text-dark small w-75">
                    Hello! I'm your POLYSKILLS Assistant. I can help you with courses, registration, payments, or certificates. How can I assist you today?
                </div>
            </div>
        </div>
        <div class="card-footer bg-white border-0 p-3 rounded-bottom-4">
            <div class="input-group">
                <input type="text" class="form-control border-end-0" placeholder="Type a message...">
                <button class="btn btn-outline-secondary border-start-0" type="button"><i class="fa-solid fa-paper-plane text-primary"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="<?php echo URLROOT; ?>/js/main.js"></script>
</body>
</html>
