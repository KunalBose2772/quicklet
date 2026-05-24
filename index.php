<?php

// Simple MVC Front Controller
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
    default:
        require_once 'app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
}
