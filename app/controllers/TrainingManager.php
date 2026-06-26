<?php
class TrainingManager extends Controller {
    private $trainerModel;

    public function __construct() {
        if (!isLoggedIn() || $_SESSION['user_role_id'] != 2) { // Assuming 2 is Training Manager
            redirect('dashboards');
        }
        // Use a model for trainers
        $this->trainerModel = $this->model('TrainerModel');
    }

    public function index() {
        $trainers = $this->trainerModel->getAllTrainers();
        $data = [
            'trainers' => $trainers
        ];
        $this->view('training_manager/index', $data);
    }

    public function approve($trainer_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->trainerModel->updateStatus($trainer_id, 'approved');
            flash('manager_msg', 'Trainer approved successfully');
            redirect('training_manager/index');
        }
    }

    public function reject($trainer_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->trainerModel->updateStatus($trainer_id, 'rejected');
            flash('manager_msg', 'Trainer rejected');
            redirect('training_manager/index');
        }
    }
    
    public function suspend($trainer_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->trainerModel->updateStatus($trainer_id, 'suspended');
            flash('manager_msg', 'Trainer suspended');
            redirect('training_manager/index');
        }
    }
}
