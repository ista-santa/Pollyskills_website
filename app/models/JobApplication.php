<?php
class JobApplication {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Check if job seeker has already applied for a vacancy
    public function hasApplied($vacancy_id, $job_seeker_id) {
        $this->db->query("SELECT id FROM job_applications WHERE vacancy_id = :vacancy_id AND job_seeker_id = :job_seeker_id");
        $this->db->bind(':vacancy_id', $vacancy_id);
        $this->db->bind(':job_seeker_id', $job_seeker_id);
        $result = $this->db->single();
        return $result !== false;
    }

    // Create job application
    public function createApplication($data) {
        $this->db->query("INSERT INTO job_applications 
            (vacancy_id, job_seeker_id, cover_letter, expected_salary, availability_date, status)
            VALUES (:vacancy_id, :job_seeker_id, :cover_letter, :expected_salary, :availability_date, 'submitted')");
        
        $this->db->bind(':vacancy_id', $data['vacancy_id']);
        $this->db->bind(':job_seeker_id', $data['job_seeker_id']);
        $this->db->bind(':cover_letter', $data['cover_letter']);
        $this->db->bind(':expected_salary', $data['expected_salary']);
        $this->db->bind(':availability_date', $data['availability_date']);
        
        if($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Get applications for a vacancy (Employer)
    public function getApplicationsByVacancy($vacancy_id) {
        $this->db->query("SELECT ja.*, u.first_name, u.last_name, u.email, u.phone, js.skills, js.experience
                          FROM job_applications ja
                          JOIN job_seekers js ON ja.job_seeker_id = js.id
                          JOIN users u ON js.user_id = u.id
                          WHERE ja.vacancy_id = :vacancy_id
                          ORDER BY ja.applied_at DESC");
        $this->db->bind(':vacancy_id', $vacancy_id);
        return $this->db->resultSet();
    }

    // Get applications by job seeker
    public function getApplicationsByJobSeeker($job_seeker_id) {
        $this->db->query("SELECT ja.*, jv.job_title, jv.company_name, jv.status as vacancy_status
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          WHERE ja.job_seeker_id = :job_seeker_id
                          ORDER BY ja.applied_at DESC");
        $this->db->bind(':job_seeker_id', $job_seeker_id);
        return $this->db->resultSet();
    }

    // Get application by ID
    public function getApplicationById($id) {
        $this->db->query("SELECT ja.*, jv.job_title, jv.company_name, u.first_name, u.last_name, u.email, u.phone, js.skills, js.experience, js.education
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          JOIN job_seekers js ON ja.job_seeker_id = js.id
                          JOIN users u ON js.user_id = u.id
                          WHERE ja.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update application status (Employer)
    public function updateApplicationStatus($application_id, $status, $employer_notes = null) {
        $this->db->query("UPDATE job_applications SET status = :status, employer_notes = :employer_notes WHERE id = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':employer_notes', $employer_notes);
        $this->db->bind(':id', $application_id);
        return $this->db->execute();
    }

    // Add application document
    public function addApplicationDocument($application_id, $document_type, $file_path) {
        $this->db->query("INSERT INTO application_documents (application_id, document_type, file_path)
                        VALUES (:application_id, :document_type, :file_path)");
        $this->db->bind(':application_id', $application_id);
        $this->db->bind(':document_type', $document_type);
        $this->db->bind(':file_path', $file_path);
        return $this->db->execute();
    }

    // Get application documents
    public function getApplicationDocuments($application_id) {
        $this->db->query("SELECT * FROM application_documents WHERE application_id = :application_id");
        $this->db->bind(':application_id', $application_id);
        return $this->db->resultSet();
    }

    // Get application statistics for employer
    public function getApplicationStats($employer_id) {
        $stats = [];
        
        $this->db->query("SELECT COUNT(*) as count 
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          WHERE jv.employer_id = :employer_id");
        $this->db->bind(':employer_id', $employer_id);
        $stats['total'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count 
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          WHERE jv.employer_id = :employer_id AND ja.status = 'submitted'");
        $this->db->bind(':employer_id', $employer_id);
        $stats['submitted'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count 
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          WHERE jv.employer_id = :employer_id AND ja.status = 'under_review'");
        $this->db->bind(':employer_id', $employer_id);
        $stats['under_review'] = $this->db->single()->count;
        
        $this->db->query("SELECT COUNT(*) as count 
                          FROM job_applications ja
                          JOIN job_vacancies jv ON ja.vacancy_id = jv.id
                          WHERE jv.employer_id = :employer_id AND ja.status = 'shortlisted'");
        $this->db->bind(':employer_id', $employer_id);
        $stats['shortlisted'] = $this->db->single()->count;
        
        return $stats;
    }
}
