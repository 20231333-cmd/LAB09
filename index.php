<?php
require_once __DIR__ . '/../app/controllers/StudentController.php';

$action = $_GET['action'] ?? 'index';

$controller = new StudentController();

if ($action === 'api') {
    $controller->api();
} else {
    $controller->index();
}
