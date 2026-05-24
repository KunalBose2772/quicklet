<?php

class HomeController {
    public function index() {
        // Load the view files
        require_once 'app/views/layouts/header.php';
        require_once 'app/views/pages/home.php';
        require_once 'app/views/layouts/footer.php';
    }
}
