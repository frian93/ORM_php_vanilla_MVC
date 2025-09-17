<?php
require_once __DIR__ . "/../models/User.php";

class UserController
{
    private $userModel;

    public function __construct($conn)
    {
        $this->userModel = new User($conn);
    }

    public function index()
    {
        // get all users
        $users = $this->userModel->all();

        // load view
        require __DIR__ . "/../views/user_list.php";
    }

    public function show($id)
    {
        $user = $this->userModel->find($id);

        echo "Hello, " . $user['name'];
    }

    public function insert($name, $email)
    {
        // Insert first
        $insert = $this->userModel->insert($name, $email);

        // Optionally echo insert status here or set flash message
        echo $insert;

        header("Location: ../index.php");
        exit;
    }
}
