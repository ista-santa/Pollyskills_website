<?php
class Pages extends Controller {
    public function __construct() {
        // Initialize models here if needed
    }

    public function index() {
        $jobVacancyModel = $this->model('JobVacancy');
        $latestVacancies = $jobVacancyModel->getApprovedVacancies(6);
        
        $data = [
            'title' => 'POLYSKILLS Platform',
            'description' => 'Welcome to POLYSKILLS - The Ultimate Learning & HR Platform',
            'latest_vacancies' => $latestVacancies
        ];

        $this->view('pages/index', $data);
    }

    public function about() {
        $data = [
            'title' => 'About Us'
        ];
        $this->view('pages/about', $data);
    }

    public function courses() {
        $data = [
            'title' => 'Training Programs'
        ];
        // For now, redirect to index or show placeholder. We'll load view later
        $this->view('pages/about', $data); // placeholder
    }

    public function recruitment() {
        header('location: ' . URLROOT . '/recruitmentController/index');
    }

    public function contact() {
        $data = [
            'title' => 'Contact Us'
        ];
        $this->view('pages/about', $data); // placeholder
    }
}
