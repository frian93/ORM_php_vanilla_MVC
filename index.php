<?php
require "config.php";
require "controllers/UserController.php";

$controller = new UserController($conn);

// Example: show list of users
$controller->index();

// Example: show one user (uncomment to test)
// $controller->show(1);

