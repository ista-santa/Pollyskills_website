<?php
class Course {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getCourses() {
        $this->db->query("SELECT courses.*, course_categories.name as category_name 
                          FROM courses 
                          LEFT JOIN course_categories ON courses.category_id = course_categories.id
                          WHERE status = 'active'
                          ORDER BY courses.created_at DESC");
        
        $results = $this->db->resultSet();
        return $results;
    }

    public function getCourseById($id) {
        $this->db->query("SELECT courses.*, course_categories.name as category_name, users.first_name, users.last_name
                          FROM courses 
                          LEFT JOIN course_categories ON courses.category_id = course_categories.id
                          LEFT JOIN trainers ON courses.trainer_id = trainers.id
                          LEFT JOIN users ON trainers.user_id = users.id
                          WHERE courses.id = :id");
        
        $this->db->bind(':id', $id);
        $row = $this->db->single();
        return $row;
    }

    public function getCourseModules($course_id) {
        $this->db->query("SELECT * FROM course_modules WHERE course_id = :course_id ORDER BY order_index ASC");
        $this->db->bind(':course_id', $course_id);
        return $this->db->resultSet();
    }

    public function getCourseCurriculum($course_id) {
        // Fetch Modules
        $modules = $this->getCourseModules($course_id);
        
        foreach($modules as $module) {
            // Fetch Chapters for each module
            $this->db->query("SELECT * FROM course_chapters WHERE module_id = :module_id ORDER BY order_index ASC");
            $this->db->bind(':module_id', $module->id);
            $chapters = $this->db->resultSet();
            
            foreach($chapters as $chapter) {
                // Fetch Lessons for each chapter
                $this->db->query("SELECT * FROM course_lessons WHERE chapter_id = :chapter_id ORDER BY order_index ASC");
                $this->db->bind(':chapter_id', $chapter->id);
                $chapter->lessons = $this->db->resultSet();
            }
            $module->chapters = $chapters;
        }
        
        return $modules;
    }

    public function getEnrolledCourses($user_id) {
        $this->db->query("SELECT courses.*, enrollments.status as enrollment_status, enrollments.enrolled_at 
                          FROM courses 
                          JOIN enrollments ON courses.id = enrollments.course_id 
                          WHERE enrollments.user_id = :user_id
                          ORDER BY enrollments.enrolled_at DESC");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }
}
