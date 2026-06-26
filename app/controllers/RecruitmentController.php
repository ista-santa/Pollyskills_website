<?php
class RecruitmentController extends Controller {
    private $recruitmentModel;

    public function __construct() {
        $this->recruitmentModel = $this->model('Recruitment');
    }

    // Public Landing Page for Recruitment Services
    public function index() {
        $data = [
            'title' => 'Recruitment Services',
            'description' => 'Connect top-tier talent with industry-leading employers.'
        ];
        $this->view('recruitment/index', $data);
    }

    // Talent Pool Directory
    public function talent_pool() {
        $talents = $this->recruitmentModel->getTalentPool();
        
        $data = [
            'title' => 'Talent Pool',
            'talents' => $talents
        ];
        
        $this->view('recruitment/talent_pool', $data);
    }
}
