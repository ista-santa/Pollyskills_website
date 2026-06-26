<?php
class Extra {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUserCertificates($user_id) {
        $this->db->query("SELECT c.*, crs.title as course_title 
                          FROM certificates c 
                          JOIN courses crs ON c.course_id = crs.id 
                          WHERE c.user_id = :user_id 
                          ORDER BY c.issue_date DESC");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    public function getUserSupportTickets($user_id) {
        $this->db->query("SELECT * FROM support_tickets WHERE user_id = :user_id ORDER BY created_at DESC");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }
}
