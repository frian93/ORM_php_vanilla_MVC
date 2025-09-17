<?php
require_once __DIR__ . "/../core/ORM.php";

class User extends ORM {
    public function __construct($conn) {
        parent::__construct($conn, "users"); // bind to "users" table
    }
}
