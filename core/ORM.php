<?php
class ORM
{
    protected $conn;
    protected $table;

    public function __construct($conn, $table)
    {
        $this->conn  = $conn;
        $this->table = $table;
    }

    public function all()
    {
        $sql = "SELECT * FROM {$this->table}";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = $id LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function insert($name, $email)
    {
        $sql = "INSERT INTO {$this->table} (name, email) VALUES ('$name', '$email')";
        $result = mysqli_query($this->conn, $sql);
        if ($result) {
            return 'success!';
        } else {
            return 'error';
        }
    }
}
