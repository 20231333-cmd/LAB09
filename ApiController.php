<?php

require_once __DIR__ . '/../models/StudentModel.php';

class ApiController
{
    public function list()
    {
        header('Content-Type: application/json');

        $studentModel = new StudentModel();
        $students = $studentModel->all();

        echo json_encode([
            'success' => true,
            'data' => $students
        ]);
    }
}
