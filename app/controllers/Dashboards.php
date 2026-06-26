<?php
class Dashboards extends Controller {
    private $courseModel;
    private $recruitmentModel;
    private $extraModel;

    public function __construct() {
        if (!isLoggedIn()) {
            header('location: ' . URLROOT . '/users/login');
        }
        $this->courseModel = $this->model('Course');
        $this->recruitmentModel = $this->model('Recruitment');
        $this->extraModel = $this->model('Extra');
        $this->trainerModel = $this->model('TrainerModel');
    }

    public function index() {
        $role_id = $_SESSION['user_role_id'];
        $data = [
            'title' => 'Dashboard',
            'role_id' => $role_id,
            'enrolled_courses' => [],
            'job_profile' => null,
            'employer_profile' => null,
            'hiring_requests' => [],
            'certificates' => [],
            'tickets' => []
        ];

        // Redirect Training Manager
        if ($role_id == 2) {
            redirect('trainingManager');
        }

        // Customer Support Data
        if ($role_id == 8) {
            $jobVacancyModel = $this->model('JobVacancy');
            $data['vacancy_stats'] = $jobVacancyModel->getVacancyStats();
        }

        // Trainer Data
        if ($role_id == 3) {
            $trainer = $this->trainerModel->getTrainerByUserId($_SESSION['user_id']);
            if (!$trainer || $trainer->approval_status != 'approved') {
                $this->view('dashboards/pending_trainer');
                return;
            }
        }

        // Fetch generic user data
        $data['tickets'] = $this->extraModel->getUserSupportTickets($_SESSION['user_id']);

        // Trainee Data
        if ($role_id == 4 || $role_id == 5) { 
            $data['enrolled_courses'] = $this->courseModel->getEnrolledCourses($_SESSION['user_id']);
            $data['certificates'] = $this->extraModel->getUserCertificates($_SESSION['user_id']);
        }
        // Job Seeker Data
        if ($role_id == 6) {
            $data['job_profile'] = $this->recruitmentModel->getJobSeekerProfile($_SESSION['user_id']);
        }
        // Employer Data
        if ($role_id == 7) {
            $employer = $this->recruitmentModel->getEmployerProfile($_SESSION['user_id']);
            $data['employer_profile'] = $employer;
            if ($employer) {
                $data['hiring_requests'] = $this->recruitmentModel->getHiringRequestsByEmployer($employer->id);
                $jobVacancyModel = $this->model('JobVacancy');
                $data['vacancies'] = $jobVacancyModel->getVacanciesByEmployer($employer->id);
            }
        }
        
        $this->view('dashboards/index', $data);
    }
}
