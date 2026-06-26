<?php
class Users extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function register() {
        // Check for POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            // Init data
            $data = [
                'roles' => $this->userModel->getRoles(),
                'role_id' => trim($_POST['role_id']),
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'role_id_err' => '',
                'first_name_err' => '',
                'last_name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Validate Data
            if (empty($data['role_id'])) {
                $data['role_id_err'] = 'Please select a role';
            }
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                // Check email
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }
            if (empty($data['first_name'])) {
                $data['first_name_err'] = 'Please enter first name';
            }
            if (empty($data['last_name'])) {
                $data['last_name_err'] = 'Please enter last name';
            }
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if ($data['password'] != $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Make sure errors are empty
            if (empty($data['email_err']) && empty($data['first_name_err']) && empty($data['password_err']) && empty($data['confirm_password_err']) && empty($data['role_id_err'])) {
                // Validated
                
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Register User
                $newUserId = $this->userModel->register($data);
                if ($newUserId) {
                    // Create Verification Token
                    $token = bin2hex(random_bytes(32));
                    $this->userModel->createEmailVerificationToken($newUserId, $token);
                    
                    // Simulate Email Sending
                    $verificationLink = URLROOT . '/users/verify/' . $token;
                    $logMessage = "[" . date('Y-m-d H:i:s') . "] VERIFICATION EMAIL SENT TO: " . $data['email'] . "\nLINK: " . $verificationLink . "\n\n";
                    file_put_contents(APPROOT . '/../verification_log.txt', $logMessage, FILE_APPEND);

                    flash('register_success', 'Registration successful! Please check your email (simulated in verification_log.txt) to verify your account.');
                    header('location: ' . URLROOT . '/users/login');
                } else {
                    die('Something went wrong');
                }

            } else {
                // Load view with errors
                $this->view('users/register', $data);
            }

        } else {
            // Init data
            $data = [
                'roles' => $this->userModel->getRoles(),
                'role_id' => '',
                'first_name' => '',
                'last_name' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'role_id_err' => '',
                'first_name_err' => '',
                'last_name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            // Load view
            $this->view('users/register', $data);
        }
    }

    public function login() {
        // Check for POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            // Init data
            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
            ];

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            }

            // Check for user/email
            if ($this->userModel->findUserByEmail($data['email'])) {
                // User found
            } else {
                // User not found
                $data['email_err'] = 'No user found';
            }

            // Make sure errors are empty
            if (empty($data['email_err']) && empty($data['password_err'])) {
                // Validated
                // Check and set logged in user
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if ($loggedInUser) {
                    if (is_null($loggedInUser->email_verified_at)) {
                        $data['email_err'] = 'Please verify your email address before logging in.';
                        $this->view('users/login', $data);
                    } else {
                        // Create Session
                        $this->createUserSession($loggedInUser);
                    }
                } else {
                    $data['password_err'] = 'Password incorrect';
                    $this->view('users/login', $data);
                }
            } else {
                // Load view with errors
                $this->view('users/login', $data);
            }

        } else {
            // Init data
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
            ];

            // Load view
            $this->view('users/login', $data);
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
        $_SESSION['user_role_id'] = $user->role_id;
        
        header('location: ' . URLROOT . '/dashboards');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role_id']);
        session_destroy();
        header('location: ' . URLROOT . '/users/login');
    }

    public function verify($token = '') {
        if (empty($token)) {
            die('Invalid or missing verification token.');
        }

        if ($this->userModel->verifyEmail($token)) {
            flash('register_success', 'Your email has been verified! You can now log in.');
            header('location: ' . URLROOT . '/users/login');
        } else {
            die('Invalid or expired verification token.');
        }
    }
}
