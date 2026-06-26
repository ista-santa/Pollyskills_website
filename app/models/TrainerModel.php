<?php
class TrainerModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllTrainers() {
        $this->db->query("SELECT t.id as trainer_id, t.approval_status, u.* 
                          FROM trainers t 
                          JOIN users u ON t.user_id = u.id
                          ORDER BY u.created_at DESC");
        return $this->db->resultSet();
    }

    public function updateStatus($trainer_id, $status) {
        $this->db->query("UPDATE trainers SET approval_status = :status WHERE id = :trainer_id");
        $this->db->bind(':status', $status);
        $this->db->bind(':trainer_id', $trainer_id);
        
        // Log activity
        if($this->db->execute()){
            $this->db->query("INSERT INTO trainer_activity_logs (trainer_id, activity_type, description) VALUES (:trainer_id, :activity, :desc)");
            $this->db->bind(':trainer_id', $trainer_id);
            $this->db->bind(':activity', 'STATUS_CHANGE');
            $this->db->bind(':desc', "Status changed to $status");
            $this->db->execute();
            return true;
        }
        return false;
    }

    public function getTrainerByUserId($user_id) {
        $this->db->query("SELECT * FROM trainers WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }
}
