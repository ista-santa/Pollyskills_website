<nav class="navbar navbar-expand-lg sticky-top mb-0">
  <div class="container">
    <a class="navbar-brand" href="<?php echo URLROOT; ?>">
        <i class="fa-solid fa-graduation-cap me-2"></i><?php echo SITENAME; ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMain" aria-controls="navbarsMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsMain">
      <ul class="navbar-nav mx-auto mb-2 mb-md-0">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo URLROOT; ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo URLROOT; ?>/pages/about">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo URLROOT; ?>/courses">Courses</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo URLROOT; ?>/pages/recruitment">Recruitment</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo URLROOT; ?>/pages/contact">Contact</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto mb-2 mb-md-0 d-flex align-items-center">
        <?php if(isset($_SESSION['user_id'])) : ?>
            <li class="nav-item me-2">
                <a class="nav-link" href="<?php echo URLROOT; ?>/dashboards">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-outline-danger btn-sm" href="<?php echo URLROOT; ?>/users/logout">Logout</a>
            </li>
        <?php else : ?>
            <li class="nav-item me-2">
                <a class="nav-link" href="<?php echo URLROOT; ?>/users/login">Log In</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-primary btn-sm" href="<?php echo URLROOT; ?>/users/register">Register Now</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
