<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-body bg-light mt-5">
            <h2>Create An Account</h2>
            <p>Please fill out this form to register with us</p>
            <form action="<?php echo URLROOT; ?>/users/register" method="post">
                <div class="form-group mb-3">
                    <label for="role_id">I want to register as: <sup>*</sup></label>
                    <select name="role_id" class="form-control form-control-lg <?php echo (!empty($data['role_id_err'])) ? 'is-invalid' : ''; ?>">
                        <option value="" disabled selected>Select Role</option>
                        <?php foreach($data['roles'] as $role) : ?>
                            <option value="<?php echo $role->id; ?>" <?php echo ($data['role_id'] == $role->id) ? 'selected' : ''; ?>><?php echo $role->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid-feedback"><?php echo $data['role_id_err']; ?></span>
                </div>
                
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label for="first_name">First Name: <sup>*</sup></label>
                        <input type="text" name="first_name" class="form-control form-control-lg <?php echo (!empty($data['first_name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['first_name']; ?>">
                        <span class="invalid-feedback"><?php echo $data['first_name_err']; ?></span>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label for="last_name">Last Name: <sup>*</sup></label>
                        <input type="text" name="last_name" class="form-control form-control-lg <?php echo (!empty($data['last_name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['last_name']; ?>">
                        <span class="invalid-feedback"><?php echo $data['last_name_err']; ?></span>
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label for="email">Email: <sup>*</sup></label>
                    <input type="email" name="email" class="form-control form-control-lg <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
                    <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                </div>
                
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label for="password">Password: <sup>*</sup></label>
                        <div class="input-group">
                            <input type="password" id="regPassword" name="password" class="form-control form-control-lg <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>">
                            <button class="btn btn-outline-secondary toggle-pass" type="button" data-target="regPassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <span class="invalid-feedback d-block"><?php echo $data['password_err']; ?></span>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label for="confirm_password">Confirm Password: <sup>*</sup></label>
                        <div class="input-group">
                            <input type="password" id="regConfirmPassword" name="confirm_password" class="form-control form-control-lg <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_password']; ?>">
                            <button class="btn btn-outline-secondary toggle-pass" type="button" data-target="regConfirmPassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <span class="invalid-feedback d-block"><?php echo $data['confirm_password_err']; ?></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <input type="submit" value="Register" class="btn btn-success w-100">
                    </div>
                    <div class="col">
                        <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-light w-100">Have an account? Login</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.toggle-pass');
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    });
});
</script>
<?php require APPROOT . '/views/inc/footer.php'; ?>
