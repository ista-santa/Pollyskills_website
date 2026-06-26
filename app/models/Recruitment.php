<?php
class Recruitment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getTalentPool() {
        // Fetch verified job seekers in the talent pool
        $this->db->query("SELECT tp.*, js.skills, js.experience, u.first_name, u.last_name, u.profile_picture 
                          FROM talent_pool tp 
                          JOIN job_seekers js ON tp.job_seeker_id = js.id 
                          JOIN users u ON js.user_id = u.id 
                          WHERE tp.status = 'active' AND js.is_verified = 1
                          ORDER BY tp.added_at DESC");
        return $this->db->resultSet();
    }

    public function getHiringRequestsByEmployer($employer_id) {
        $this->db->query("SELECT * FROM hiring_requests WHERE employer_id = :employer_id ORDER BY created_at DESC");
        $this->db->bind(':employer_id', $employer_id);
        return $this->db->resultSet();
    }

    public function getJobSeekerProfile($user_id) {
        $this->db->query("SELECT js.*, tp.status as pool_status 
                          FROM job_seekers js 
                          LEFT JOIN talent_pool tp ON js.id = tp.job_seeker_id 
                          WHERE js.user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }

    public function getEmployerProfile($user_id) {
        $this->db->query("SELECT * FROM employers WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }
}
