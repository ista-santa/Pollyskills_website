<?php
class Vacancy extends Controller {
    private $jobVacancyModel;

    public function __construct() {
        $this->jobVacancyModel = $this->model('JobVacancy');
        $this->notificationModel = $this->model('Notification');
    }

    // Public job listings page
    public function index() {
        $vacancies = $this->jobVacancyModel->getApprovedVacancies();
        $categories = $this->jobVacancyModel->getCategories();
        
        $data = [
            'title' => 'Job Vacancies',
            'vacancies' => $vacancies,
            'categories' => $categories
        ];
        
        $this->view('vacancy/index', $data);
    }

    // Job details page
    public function show($id) {
        $vacancy = $this->jobVacancyModel->getVacancyById($id);
        
        if(!$vacancy) {
            redirect('vacancy/index');
        }
        
        $required_docs = $this->jobVacancyModel->getRequiredDocuments($id);
        
        $data = [
            'title' => $vacancy->job_title,
            'vacancy' => $vacancy,
            'required_docs' => $required_docs
        ];
        
        $this->view('vacancy/show', $data);
    }

    // Create new vacancy (Employer only)
    public function create() {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 7) {
            redirect('dashboards');
        }
        
        $employer_id = $this->jobVacancyModel->getEmployerIdByUserId($_SESSION['user_id']);
        
        if(!$employer_id) {
            redirect('dashboards');
        }
        
        $categories = $this->jobVacancyModel->getCategories();
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'employer_id' => $employer_id,
                'category_id' => trim($_POST['category_id']),
                'job_title' => trim($_POST['job_title']),
                'job_description' => trim($_POST['job_description']),
                'responsibilities' => trim($_POST['responsibilities']),
                'qualifications' => trim($_POST['qualifications']),
                'benefits' => trim($_POST['benefits']),
                'number_of_positions' => trim($_POST['number_of_positions']),
                'employment_type' => trim($_POST['employment_type']),
                'work_location' => trim($_POST['work_location']),
                'salary' => trim($_POST['salary']),
                'application_deadline' => trim($_POST['application_deadline']),
                'expected_start_date' => trim($_POST['expected_start_date']),
                'application_method_email' => trim($_POST['application_method_email']),
                'application_method_whatsapp' => trim($_POST['application_method_whatsapp']),
                'application_method_website' => trim($_POST['application_method_website']),
                'application_method_office' => trim($_POST['application_method_office']),
                'required_documents' => isset($_POST['required_documents']) ? $_POST['required_documents'] : [],
                'categories' => $categories,
                'title' => 'Create Job Vacancy'
            ];

            // Validation
            if(empty($data['job_title'])) {
                $data['job_title_err'] = 'Job title is required';
            }
            if(empty($data['category_id'])) {
                $data['category_id_err'] = 'Category is required';
            }
            if(empty($data['job_description'])) {
                $data['job_description_err'] = 'Job description is required';
            }
            if(empty($data['number_of_positions'])) {
                $data['number_of_positions_err'] = 'Number of positions is required';
            }
            if(empty($data['employment_type'])) {
                $data['employment_type_err'] = 'Employment type is required';
            }
            if(empty($data['work_location'])) {
                $data['work_location_err'] = 'Work location is required';
            }
            if(empty($data['application_deadline'])) {
                $data['application_deadline_err'] = 'Application deadline is required';
            }

            if(empty($data['job_title_err']) && empty($data['category_id_err']) && empty($data['job_description_err']) && 
               empty($data['number_of_positions_err']) && empty($data['employment_type_err']) && 
               empty($data['work_location_err']) && empty($data['application_deadline_err'])) {
                
                $vacancy_id = $this->jobVacancyModel->createVacancy($data);
                
                if($vacancy_id) {
                    if(!empty($data['required_documents'])) {
                        $this->jobVacancyModel->addRequiredDocuments($vacancy_id, $data['required_documents']);
                    }
                    
                    // Notify employer
                    $this->notificationModel->createNotification(
                        $_SESSION['user_id'],
                        $vacancy_id,
                        'vacancy_submitted',
                        'Vacancy Submitted',
                        'Your job vacancy has been submitted and is pending approval by Customer Support.',
                        '/vacancy/myVacancies'
                    );
                    
                    flash('vacancy_message', 'Vacancy submitted successfully. It is pending approval by Customer Support.');
                    redirect('vacancy/myVacancies');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('vacancy/create', $data);
            }
        } else {
            $data = [
                'employer_id' => $employer_id,
                'category_id' => '',
                'job_title' => '',
                'job_description' => '',
                'responsibilities' => '',
                'qualifications' => '',
                'benefits' => '',
                'number_of_positions' => '',
                'employment_type' => '',
                'work_location' => '',
                'salary' => '',
                'application_deadline' => '',
                'expected_start_date' => '',
                'application_method_email' => '',
                'application_method_whatsapp' => '',
                'application_method_website' => '',
                'application_method_office' => '',
                'required_documents' => [],
                'categories' => $categories,
                'title' => 'Create Job Vacancy'
            ];
            
            $this->view('vacancy/create', $data);
        }
    }

    // Edit vacancy (Employer only)
    public function edit($id) {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 7) {
            redirect('dashboards');
        }
        
        $employer_id = $this->jobVacancyModel->getEmployerIdByUserId($_SESSION['user_id']);
        $vacancy = $this->jobVacancyModel->getVacancyById($id);
        
        if(!$vacancy || $vacancy->employer_id != $employer_id) {
            redirect('vacancy/myVacancies');
        }
        
        $categories = $this->jobVacancyModel->getCategories();
        $required_docs = $this->jobVacancyModel->getRequiredDocuments($id);
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'vacancy_id' => $id,
                'employer_id' => $employer_id,
                'category_id' => trim($_POST['category_id']),
                'job_title' => trim($_POST['job_title']),
                'job_description' => trim($_POST['job_description']),
                'responsibilities' => trim($_POST['responsibilities']),
                'qualifications' => trim($_POST['qualifications']),
                'benefits' => trim($_POST['benefits']),
                'number_of_positions' => trim($_POST['number_of_positions']),
                'employment_type' => trim($_POST['employment_type']),
                'work_location' => trim($_POST['work_location']),
                'salary' => trim($_POST['salary']),
                'application_deadline' => trim($_POST['application_deadline']),
                'expected_start_date' => trim($_POST['expected_start_date']),
                'application_method_email' => trim($_POST['application_method_email']),
                'application_method_whatsapp' => trim($_POST['application_method_whatsapp']),
                'application_method_website' => trim($_POST['application_method_website']),
                'application_method_office' => trim($_POST['application_method_office']),
                'required_documents' => isset($_POST['required_documents']) ? $_POST['required_documents'] : [],
                'categories' => $categories,
                'title' => 'Edit Job Vacancy'
            ];

            // Validation
            if(empty($data['job_title'])) {
                $data['job_title_err'] = 'Job title is required';
            }
            if(empty($data['category_id'])) {
                $data['category_id_err'] = 'Category is required';
            }
            if(empty($data['job_description'])) {
                $data['job_description_err'] = 'Job description is required';
            }
            if(empty($data['number_of_positions'])) {
                $data['number_of_positions_err'] = 'Number of positions is required';
            }
            if(empty($data['employment_type'])) {
                $data['employment_type_err'] = 'Employment type is required';
            }
            if(empty($data['work_location'])) {
                $data['work_location_err'] = 'Work location is required';
            }
            if(empty($data['application_deadline'])) {
                $data['application_deadline_err'] = 'Application deadline is required';
            }

            if(empty($data['job_title_err']) && empty($data['category_id_err']) && empty($data['job_description_err']) && 
               empty($data['number_of_positions_err']) && empty($data['employment_type_err']) && 
               empty($data['work_location_err']) && empty($data['application_deadline_err'])) {
                
                if($this->jobVacancyModel->updateVacancy($data)) {
                    $this->jobVacancyModel->deleteRequiredDocuments($id);
                    if(!empty($data['required_documents'])) {
                        $this->jobVacancyModel->addRequiredDocuments($id, $data['required_documents']);
                    }
                    
                    flash('vacancy_message', 'Vacancy updated successfully. It is pending approval again.');
                    redirect('vacancy/myVacancies');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('vacancy/edit', $data);
            }
        } else {
            $data = [
                'vacancy_id' => $id,
                'employer_id' => $employer_id,
                'category_id' => $vacancy->category_id,
                'job_title' => $vacancy->job_title,
                'job_description' => $vacancy->job_description,
                'responsibilities' => $vacancy->responsibilities,
                'qualifications' => $vacancy->qualifications,
                'benefits' => $vacancy->benefits,
                'number_of_positions' => $vacancy->number_of_positions,
                'employment_type' => $vacancy->employment_type,
                'work_location' => $vacancy->work_location,
                'salary' => $vacancy->salary,
                'application_deadline' => $vacancy->application_deadline,
                'expected_start_date' => $vacancy->expected_start_date,
                'application_method_email' => $vacancy->application_method_email,
                'application_method_whatsapp' => $vacancy->application_method_whatsapp,
                'application_method_website' => $vacancy->application_method_website,
                'application_method_office' => $vacancy->application_method_office,
                'required_documents' => array_column($required_docs, 'document_type'),
                'categories' => $categories,
                'title' => 'Edit Job Vacancy'
            ];
            
            $this->view('vacancy/edit', $data);
        }
    }

    // Delete vacancy (Employer only)
    public function delete($id) {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 7) {
            redirect('dashboards');
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $employer_id = $this->jobVacancyModel->getEmployerIdByUserId($_SESSION['user_id']);
            
            if($this->jobVacancyModel->deleteVacancy($id, $employer_id)) {
                flash('vacancy_message', 'Vacancy deleted successfully');
                redirect('vacancy/myVacancies');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('vacancy/myVacancies');
        }
    }

    // My vacancies (Employer dashboard)
    public function myVacancies() {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 7) {
            redirect('dashboards');
        }
        
        $employer_id = $this->jobVacancyModel->getEmployerIdByUserId($_SESSION['user_id']);
        $vacancies = $this->jobVacancyModel->getVacanciesByEmployer($employer_id);
        
        $data = [
            'title' => 'My Vacancies',
            'vacancies' => $vacancies
        ];
        
        $this->view('vacancy/my_vacancies', $data);
    }

    // Customer Support: Manage vacancies
    public function manage($status = '') {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 8) {
            redirect('dashboards');
        }
        
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $vacancies = $this->jobVacancyModel->getAllVacancies($search, $status);
        
        $data = [
            'title' => 'Manage Vacancies',
            'vacancies' => $vacancies,
            'status_filter' => $status,
            'search' => $search
        ];
        
        $this->view('vacancy/manage', $data);
    }

    // Customer Support: Review vacancy
    public function review($id) {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 8) {
            redirect('dashboards');
        }
        
        $vacancy = $this->jobVacancyModel->getVacancyById($id);
        $required_docs = $this->jobVacancyModel->getRequiredDocuments($id);
        $comments = $this->jobVacancyModel->getComments($id);
        
        if(!$vacancy) {
            redirect('vacancy/manage');
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $action = trim($_POST['action']);
            $reason = trim($_POST['reason']);
            $comment = trim($_POST['comment']);
            
            $old_status = $vacancy->status;
            $new_status = '';
            
            if($action == 'approve') {
                $new_status = 'approved';
                $this->jobVacancyModel->updateVacancyStatus($id, $new_status, $_SESSION['user_id']);
                // Notify employer
                $this->notificationModel->notifyVacancyStatusChange($id, $new_status, $vacancy->user_id);
                flash('vacancy_message', 'Vacancy approved successfully');
            } elseif($action == 'reject') {
                $new_status = 'rejected';
                $this->jobVacancyModel->updateVacancyStatus($id, $new_status, null, $reason);
                // Notify employer
                $this->notificationModel->notifyVacancyStatusChange($id, $new_status, $vacancy->user_id);
                flash('vacancy_message', 'Vacancy rejected');
            } elseif($action == 'request_modification') {
                $new_status = 'modification_requested';
                $this->jobVacancyModel->updateVacancyStatus($id, $new_status, null, $reason);
                // Notify employer
                $this->notificationModel->notifyVacancyStatusChange($id, $new_status, $vacancy->user_id);
                flash('vacancy_message', 'Modification requested');
            }
            
            $this->jobVacancyModel->addStatusHistory($id, $old_status, $new_status, $_SESSION['user_id'], $reason);
            
            if(!empty($comment)) {
                $this->jobVacancyModel->addComment($id, $_SESSION['user_id'], $comment);
            }
            
            redirect('vacancy/manage');
        }
        
        $data = [
            'title' => 'Review Vacancy',
            'vacancy' => $vacancy,
            'required_docs' => $required_docs,
            'comments' => $comments
        ];
        
        $this->view('vacancy/review', $data);
    }

    // Apply for job (Job Seeker only)
    public function apply($id) {
        if(!isLoggedIn()) {
            redirect('users/login');
        }
        
        if($_SESSION['user_role_id'] != 6) {
            redirect('dashboards');
        }
        
        $vacancy = $this->jobVacancyModel->getVacancyById($id);
        
        if(!$vacancy || $vacancy->status != 'approved') {
            flash('vacancy_message', 'This vacancy is not available for application', 'alert alert-danger');
            redirect('vacancy/index');
        }
        
        $job_seeker_id = $this->jobVacancyModel->getJobSeekerIdByUserId($_SESSION['user_id']);
        
        if(!$job_seeker_id) {
            flash('vacancy_message', 'Please complete your profile first', 'alert alert-warning');
            redirect('dashboards');
        }
        
        $jobApplicationModel = $this->model('JobApplication');
        
        // Check if already applied
        if($jobApplicationModel->hasApplied($id, $job_seeker_id)) {
            flash('vacancy_message', 'You have already applied for this position', 'alert alert-warning');
            redirect('vacancy/show/' . $id);
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'vacancy_id' => $id,
                'job_seeker_id' => $job_seeker_id,
                'cover_letter' => trim($_POST['cover_letter']),
                'expected_salary' => trim($_POST['expected_salary']),
                'availability_date' => trim($_POST['availability_date']),
                'title' => 'Apply for ' . $vacancy->job_title,
                'vacancy' => $vacancy
            ];
            
            // Create application
            $application_id = $jobApplicationModel->createApplication($data);
            
            if($application_id) {
                // Handle file uploads (simplified - in production, you'd need proper file handling)
                // For now, we'll just create the application record
                
                // Notify employer about new application
                $this->notificationModel->notifyNewApplication($id, $vacancy->user_id);
                
                flash('vacancy_message', 'Application submitted successfully! The employer will review your application.');
                redirect('vacancy/show/' . $id);
            } else {
                flash('vacancy_message', 'Something went wrong. Please try again.', 'alert alert-danger');
                $this->view('vacancy/apply', $data);
            }
        } else {
            $data = [
                'title' => 'Apply for ' . $vacancy->job_title,
                'vacancy' => $vacancy
            ];
            
            $this->view('vacancy/apply', $data);
        }
    }
}
