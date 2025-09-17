<?php
require "../config.php";
require "../controllers/UserController.php";

$controller = new UserController($conn);



if (isset($_POST['submit'])) {
    // Route POST requests here; you can differentiate by e.g. a hidden input "action"
    $action = $_POST['action'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($action === 'insert') {
        $controller->insert($name, $email);
    } else {
        // Unknown POST action or handle default
        http_response_code(400);
        echo "Bad request";
    }
}
