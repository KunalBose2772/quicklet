<?php
// TEMPORARY INCLUDE FOR CLIENT DEMO
// This loads the commerce landing page directly on the root URL, fixing relative asset paths like the logo!
require_once 'app/views/pages/commerce-landing.php';
exit;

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
