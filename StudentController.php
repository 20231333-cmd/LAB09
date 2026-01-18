<?php
require_once __DIR__ . '/../models/StudentModel.php';

class StudentController {
    private $model;

    public function __construct() {
        $this->model = new StudentModel();
    }

    // render giao diện
    public function index() {
        require_once __DIR__ . '/../views/students/index.php';
    }

    // API Ajax
    public function api() {
        header('Content-Type: application/json');

        $action = $_GET['action'] ?? 'list';

        switch ($action) {
            case 'list':
                echo json_encode([
                    'success' => true,
                    'data' => $this->model->all()
                ]);
                break;

            case 'delete':
                $id = $_POST['id'] ?? 0;
                $this->model->delete($id);
                echo json_encode(['success' => true]);
                break;

            // create / update làm ở bước sau
        }
    }
}
