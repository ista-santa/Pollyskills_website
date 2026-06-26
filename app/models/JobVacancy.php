<?php
class JobVacancy {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all job categories
    public function getCategories() {
        $this->db->query("SELECT * FROM job_categories ORDER BY name ASC");
        return $this->db->resultSet();
    }

    // Get category by ID
    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM job_categories WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Create new job vacancy
    public function createVacancy($data) {
        $this->db->query("INSERT INTO job_vacancies 
            (employer_id, category_id, job_title, job_description, responsibilities, qualifications, benefits, 
            number_of_positions, employment_type, work_location, salary, application_deadline, expected_start_date,
            application_method_email, application_method_whatsapp, application_method_website, application_method_office, status)
            VALUES 
            (:employer_id, :category_id, :job_title, :job_description, :responsibilities, :qualifications, :benefits,
            :number_of_positions, :employment_type, :work_location, :salary, :application_deadline, :expected_start_date,
            :application_method_email, :application_method_whatsapp, :application_method_website, :application_method_office, 'pending')");
        
        $this->db->bind(':employer_id', $data['employer_id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':job_title', $data['job_title']);
        $this->db->bind(':job_description', $data['job_description']);
        $this->db->bind(':responsibilities', $data['responsibilities']);
        $this->db->bind(':qualifications', $data['qualifications']);
        $this->db->bind(':benefits', $data['benefits']);
        $this->db->bind(':number_of_positions', $data['number_of_positions']);
        $this->db->bind(':employment_type', $data['employment_type']);
        $this->db->bind(':work_location', $data['work_location']);
        $this->db->bind(':salary', $data['salary']);
        $this->db->bind(':application_deadline', $data['application_deadline']);
        $this->db->bind(':expected_start_date', $data['expected_start_date']);
        $this->db->bind(':application_method_email', $data['application_method_email']);
        $this->db->bind(':application_method_whatsapp', $data['application_method_whatsapp']);
        $this->db->bind(':application_method_website', $data['application_method_website']);
        $this->db->bind(':application_method_office', $data['application_method_office']);
        
        if($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Add required documents for a vacancy
    public function addRequiredDocuments($vacancy_id, $documents) {
        foreach($documents as $doc_type) {
            $this->db->query("INSERT INTO required_documents (vacancy_id, document_type, is_required) 
                            VALUES (:vacancy_id, :document_type, 1)");
            $this->db->bind(':vacancy_id', $vacancy_id);
            $this->db->bind(':document_type', $doc_type);
            $this->db->execute();
        }
    }

    // Get vacancy by ID with full details
    public function getVacancyById($id) {
        $this->db->query("SELECT jv.*, jc.name as category_name, e.company_name, e.contact_person, u.email as employer_email
                          FROM job_vacancies jv
                          JOIN job_categories jc ON jv.category_id = jc.id
                          JOIN employers e ON jv.employer_id = e.id
                          JOIN users u ON e.user_id = u.id
                          WHERE jv.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get vacancies by employer
    public function getVacanciesByEmployer($employer_id, $status = null) {
        if($status) {
            $this->db->query("SELECT jv.*, jc.name as category_name, 
                            (SELECT COUNT(*) FROM job_applications WHERE vacancy_id = jv.id) as application_count
                            FROM job_vacancies jv
                            JOIN job_categories jc ON jv.category_id = jc.id
                            WHERE jv.employer_id = :employer_id AND jv.status = :status
                            ORDER BY jv.created_at DESC");
            $this->db->bind(':status', $status);
        } else {
            $this->db->query("SELECT jv.*, jc.name as category_name,
                            (SELECT COUNT(*) FROM job_applications WHERE vacancy_id = jv.id) as application_count
                            FROM job_vacancies jv
                            JOIN job_categories jc ON jv.category_id = jc.id
                            WHERE jv.employer_id = :employer_id
                            ORDER BY jv.created_at DESC");
        }
        $this->db->bind(':employer_id', $employer_id);
        return $this->db->resultSet();
    }

    // Get approved vacancies for public display
    public function getApprovedVacancies($limit = null, $offset = 0) {
        $query = "SELECT jv.*, jc.name as category_name, e.company_name
                  FROM job_vacancies jv
                  JOIN job_categories jc ON jv.category_id = jc.id
                  JOIN employers e ON jv.employer_id = e.id
                  WHERE jv.status = 'approved' AND jv.application_deadline >= CURDATE()
                  ORDER BY jv.approved_date DESC";
        
        if($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
            $this->db->query($query);
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
            $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        } else {
            $this->db->query($query);
        }
        
        return $this->db->resultSet();
    }

    // Get vacancies by status for customer support
    public function getVacanciesByStatus($status) {
        $this->db->query("SELECT jv.*, jc.name as category_name, e.company_name, u.first_name, u.last_name
                          FROM job_vacancies jv
                          JOIN job_categories jc ON jv.category_id = jc.id
                          JOIN employers e ON jv.employer_id = e.id
                          JOIN users u ON e.user_id = u.id
                          WHERE jv.status = :status
                          ORDER BY jv.created_at DESC");
        $this->db->bind(':status', $status);
        return $this->db->resultSet();
    }

    // Get all vacancies for customer support
    public function getAllVacancies($search = '', $status = '') {
        $query = "SELECT jv.*, jc.name as category_name, e.company_name, u.first_name, u.last_name
                  FROM job_vacancies jv
                  JOIN job_categories jc ON jv.category_id = jc.id
                  JOIN employers e ON jv.employer_id = e.id
                  JOIN users u ON e.user_id = u.id
                  WHERE 1=1";
        
        if(!empty($search)) {
            $query .= " AND (jv.job_title LIKE :search OR e.company_name LIKE :search)";
        }
        
        if(!empty($status)) {
            $query .= " AND jv.status = :status";
        }
        
        $query .= " ORDER BY jv.created_at DESC";
        
        $this->db->query($query);
        
        if(!empty($search)) {
            $searchTerm = "%{$search}%";
            $this->db->bind(':search', $searchTerm);
        }
        
        if(!empty($status)) {
            $this->db->bind(':status', $status);
        }
        
        return $this->db->resultSet();
    }

    // Update vacancy status
    public function updateVacancyStatus($vacancy_id, $status, $approved_by = null, $reason = null) {
        $this->db->query("UPDATE job_vacancies SET status = :status");
        
        if($status == 'approved') {
            $this->db->query("UPDATE job_vacancies SET status = :status, approved_date = NOW(), approved_by = :approved_by WHERE id = :id");
            $this->db->bind(':approved_by', $approved_by);
        } elseif($status == 'rejected') {
            $this->db->query("UPDATE job_vacancies SET status = :status, rejection_reason = :reason WHERE id = :id");
            $this->db->bind(':reason', $reason);
        } elseif($status == 'modification_requested') {
            $this->db->query("UPDATE job_vacancies SET status = :status, modification_request = :reason WHERE id = :id");
            $this->db->bind(':reason', $reason);
        }
        
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $vacancy_id);
        
        return $this->db->execute();
    }

    // Add status history
    public function addStatusHistory($vacancy_id, $old_status, $new_status, $changed_by, $reason = null) {
        $this->db->query("INSERT INTO vacancy_status_history 
                        (vacancy_id, old_status, new_status, changed_by, change_reason)
                        VALUES (:vacancy_id, :old_status, :new_status, :changed_by, :change_reason)");
        $this->db->bind(':vacancy_id', $vacancy_id);
        $this->db->bind(':old_status', $old_status);
        $this->db->bind(':new_status', $new_status);
        $this->db->bind(':changed_by', $changed_by);
        $this->db->bind(':change_reason', $reason);
        return $this->db->execute();
    }

    // Get required documents for a vacancy
    public function getRequiredDocuments($vacancy_id) {
        $this->db->query("SELECT * FROM required_documents WHERE vacancy_id = :vacancy_id");
        $this->db->bind(':vacancy_id', $vacancy_id);
        return $this->db->resultSet();
    }

    // Update vacancy
    public function updateVacancy($data) {
        $this->db->query("UPDATE job_vacancies SET
            category_id = :category_id,
            job_title = :job_title,
            job_description = :job_description,
            responsibilities = :responsibilities,
            qualifications = :qualifications,
            benefits = :benefits,
            number_of_positions = :number_of_positions,
            employment_type = :employment_type,
            work_location = :work_location,
            salary = :salary,
            application_deadline = :application_deadline,
            expected_start_date = :expected_start_date,
            application_method_email = :application_method_email,
            application_method_whatsapp = :application_method_whatsapp,
            application_method_website = :application_method_website,
            application_method_office = :application_method_office,
            status = 'pending'
            WHERE id = :id AND employer_id = :employer_id");
        
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':job_title', $data['job_title']);
        $this->db->bind(':job_description', $data['job_description']);
        $this->db->bind(':responsibilities', $data['responsibilities']);
        $this->db->bind(':qualifications', $data['qualifications']);
        $this->db->bind(':benefits', $data['benefits']);
        $this->db->bind(':number_of_positions', $data['number_of_positions']);
        $this->db->bind(':employment_type', $data['employment_type']);
        $this->db->bind(':work_location', $data['work_location']);
        $this->db->bind(':salary', $data['salary']);
        $this->db->bind(':application_deadline', $data['application_deadline']);
        $this->db->bind(':expected_start_date', $data['expected_start_date']);
        $this->db->bind(':application_method_email', $data['application_method_email']);
        $this->db->bind(':application_method_whatsapp', $data['application_method_whatsapp']);
        $this->db->bind(':application_method_website', $data['application_method_website']);
        $this->db->bind(':application_method_office', $data['application_method_office']);
        $this->db->bind(':id', $data['vacancy_id']);
        $this->db->bind(':employer_id', $data['employer_id']);
        
        return $this->db->execute();
    }

    // Delete required documents for a vacancy
    public function deleteRequiredDocuments($vacancy_id) {
        $this->db->query("DELETE FROM required_documents WHERE vacancy_id = :vacancy_id");
        $this->db->bind(':vacancy_id', $vacancy_id);
        return $this->db->execute();
    }

    // Delete vacancy
    public function deleteVacancy($vacancy_id, $employer_id) {
        $this->db->query("DELETE FROM job_vacancies WHERE id = :id AND employer_id = :employer_id");
        $this->db->bind(':id', $vacancy_id);
        $this->db->bind(':employer_id', $employer_id);
        return $this->db->execute();
    }

    // Get vacancy statistics
    public function getVacancyStats() {
        $stats = [];
        
        $this->db->query("SELECT COUNT(*) as count FROM job_vacancies WHERE status = 'pending'");
        $stats['pending'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count FROM job_vacancies WHERE status = 'approved'");
        $stats['approved'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count FROM job_vacancies WHERE status = 'rejected'");
        $stats['rejected'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count FROM job_vacancies WHERE status = 'modification_requested'");
        $stats['modification_requested'] = $this->db->single()->count;
        
        return $stats;
    }

    // Add comment to vacancy
    public function addComment($vacancy_id, $user_id, $comment, $is_internal = false) {
        $this->db->query("INSERT INTO vacancy_comments (vacancy_id, user_id, comment, is_internal)
                        VALUES (:vacancy_id, :user_id, :comment, :is_internal)");
        $this->db->bind(':vacancy_id', $vacancy_id);
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':comment', $comment);
        $this->db->bind(':is_internal', $is_internal);
        return $this->db->execute();
    }

    // Get comments for vacancy
    public function getComments($vacancy_id) {
        $this->db->query("SELECT vc.*, u.first_name, u.last_name, u.role_id
                          FROM vacancy_comments vc
                          JOIN users u ON vc.user_id = u.id
                          WHERE vc.vacancy_id = :vacancy_id
                          ORDER BY vc.created_at ASC");
        $this->db->bind(':vacancy_id', $vacancy_id);
        return $this->db->resultSet();
    }

    // Get employer ID by user ID
    public function getEmployerIdByUserId($user_id) {
        $this->db->query("SELECT id FROM employers WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        $result = $this->db->single();
        return $result ? $result->id : null;
    }

    // Get job seeker ID by user ID
    public function getJobSeekerIdByUserId($user_id) {
        $this->db->query("SELECT id FROM job_seekers WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        $result = $this->db->single();
        return $result ? $result->id : null;
    }
}
