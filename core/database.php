<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "csmpl@123";
    private $name = "sample_lms";
    /** @var mysqli */

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->name
        );

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        } else {
            // echo 'Connection Succefully';
        }
    }

    public function getConnection() : mysqli
    {
        return $this->conn;
    }
}
