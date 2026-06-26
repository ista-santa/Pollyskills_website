<?php
class Notification {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Create notification
    public function createNotification($user_id, $vacancy_id, $notification_type, $title, $message, $link = null) {
        $this->db->query("INSERT INTO vacancy_notifications 
            (user_id, vacancy_id, notification_type, title, message, link)
            VALUES (:user_id, :vacancy_id, :notification_type, :title, :message, :link)");
        
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':vacancy_id', $vacancy_id);
        $this->db->bind(':notification_type', $notification_type);
        $this->db->bind(':title', $title);
        $this->db->bind(':message', $message);
        $this->db->bind(':link', $link);
        
        return $this->db->execute();
    }

    // Get notifications for user
    public function getUserNotifications($user_id, $limit = 10) {
        $this->db->query("SELECT * FROM vacancy_notifications 
                          WHERE user_id = :user_id 
                          ORDER BY created_at DESC 
                          LIMIT :limit");
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Get unread notifications count
    public function getUnreadCount($user_id) {
        $this->db->query("SELECT COUNT(*) as count FROM vacancy_notifications 
                          WHERE user_id = :user_id AND is_read = 0");
        $this->db->bind(':user_id', $user_id);
        $result = $this->db->single();
        return $result->count;
    }

    // Mark notification as read
    public function markAsRead($notification_id) {
        $this->db->query("UPDATE vacancy_notifications SET is_read = 1 WHERE id = :id");
        $this->db->bind(':id', $notification_id);
        return $this->db->execute();
    }

    // Mark all notifications as read for user
    public function markAllAsRead($user_id) {
        $this->db->query("UPDATE vacancy_notifications SET is_read = 1 WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }

    // Delete notification
    public function deleteNotification($notification_id) {
        $this->db->query("DELETE FROM vacancy_notifications WHERE id = :id");
        $this->db->bind(':id', $notification_id);
        return $this->db->execute();
    }

    // Notify employer about vacancy status change
    public function notifyVacancyStatusChange($vacancy_id, $status, $employer_user_id) {
        $title = '';
        $message = '';
        $link = '/vacancy/myVacancies';
        
        switch($status) {
            case 'approved':
                $title = 'Vacancy Approved';
                $message = 'Your job vacancy has been approved and is now publicly visible.';
                break;
            case 'rejected':
                $title = 'Vacancy Rejected';
                $message = 'Your job vacancy has been rejected. Please review the feedback and make necessary changes.';
                break;
            case 'modification_requested':
                $title = 'Modification Requested';
                $message = 'Your job vacancy requires modifications. Please review the feedback and update accordingly.';
                break;
            default:
                return false;
        }
        
        return $this->createNotification($employer_user_id, $vacancy_id, 'vacancy_' . $status, $title, $message, $link);
    }

    // Notify job seeker about application status
    public function notifyApplicationStatusChange($application_id, $status, $job_seeker_user_id, $vacancy_id) {
        $title = '';
        $message = '';
        $link = '/vacancy/show/' . $vacancy_id;
        
        switch($status) {
            case 'under_review':
                $title = 'Application Under Review';
                $message = 'Your job application is now being reviewed by the employer.';
                break;
            case 'shortlisted':
                $title = 'Application Shortlisted';
                $message = 'Congratulations! Your application has been shortlisted for the position.';
                break;
            case 'interview_scheduled':
                $title = 'Interview Scheduled';
                $message = 'An interview has been scheduled for your application. Check your email for details.';
                break;
            case 'offered':
                $title = 'Job Offer';
                $message = 'Congratulations! You have received a job offer. Please respond to the employer.';
                break;
            case 'rejected':
                $title = 'Application Rejected';
                $message = 'Unfortunately, your application was not selected for this position.';
                break;
            default:
                return false;
        }
        
        return $this->createNotification($job_seeker_user_id, $vacancy_id, 'application_' . $status, $title, $message, $link);
    }

    // Notify employer about new application
    public function notifyNewApplication($vacancy_id, $employer_user_id) {
        $title = 'New Application Received';
        $message = 'A new job application has been submitted for your vacancy.';
        $link = '/vacancy/show/' . $vacancy_id;
        
        return $this->createNotification($employer_user_id, $vacancy_id, 'application_received', $title, $message, $link);
    }
}
