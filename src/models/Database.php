<?php

namespace src\models;

use mysqli;

class Database
{
    private $servername = "127.0.0.1";
    private $username = "root";
    private $password = "mysql";
    private $database = "php1";


    public function connect()
    {
        // Create connection
        $conn = new mysqli($this->servername, $this->username, $this->password, $this->database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    }
}
