<?php
class Courses extends Controller {
    private $courseModel;

    public function __construct() {
        $this->courseModel = $this->model('Course');
    }

    public function index() {
        $courses = $this->courseModel->getCourses();

        $data = [
            'title' => 'Training Programs',
            'courses' => $courses
        ];

        $this->view('courses/index', $data);
    }

    public function show($id) {
        $course = $this->courseModel->getCourseById($id);
        $modules = $this->courseModel->getCourseModules($id);

        if(empty($course)) {
            // Redirect if not found
            header('location: ' . URLROOT . '/courses');
        }

        $data = [
            'course' => $course,
            'modules' => $this->courseModel->getCourseCurriculum($id)
        ];

        $this->view('courses/show', $data);
    }
}
