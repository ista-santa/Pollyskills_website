<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Register user
    public function register($data) {
        $this->db->query('INSERT INTO users (role_id, first_name, last_name, email, password, status) VALUES(:role_id, :first_name, :last_name, :email, :password, :status)');
        
        // Bind values
        $this->db->bind(':role_id', $data['role_id']);
        $this->db->bind(':first_name', $data['first_name']);
        $this->db->bind(':last_name', $data['last_name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':status', 'pending'); // Require verification

        // Execute
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Login user
    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row->password;
            if (password_verify($password, $hashed_password)) {
                return $row;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    // Find user by email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    // Get roles for registration
    public function getRoles() {
        $this->db->query('SELECT * FROM roles WHERE id NOT IN (1) ORDER BY id ASC'); // Exclude Super Admin from public registration
        return $this->db->resultSet();
    }

    // Email Verification methods
    public function createEmailVerificationToken($user_id, $token) {
        $this->db->query('INSERT INTO email_verifications (user_id, token) VALUES (:user_id, :token)');
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':token', $token);
        return $this->db->execute();
    }

    public function verifyEmail($token) {
        $this->db->query('SELECT user_id FROM email_verifications WHERE token = :token');
        $this->db->bind(':token', $token);
        $row = $this->db->single();

        if ($row) {
            $user_id = $row->user_id;
            // Update user
            $this->db->query('UPDATE users SET status = "active", email_verified_at = CURRENT_TIMESTAMP WHERE id = :user_id');
            $this->db->bind(':user_id', $user_id);
            if ($this->db->execute()) {
                // Delete token
                $this->db->query('DELETE FROM email_verifications WHERE user_id = :user_id');
                $this->db->bind(':user_id', $user_id);
                $this->db->execute();
                return true;
            }
        }
        return false;
    }
}
