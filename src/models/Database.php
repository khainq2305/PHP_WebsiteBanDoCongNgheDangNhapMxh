<?php

namespace src\models;

use mysqli;



class Database
{
    private $servername;
    private $username;
    private $password;
    private $database;


    public function __construct()
    {
        $this->servername = '127.0.0.1';
        $this->username = getenv('DB_USER');
        $this->password = getenv('DB_PASSWORD');
        $this->database = getenv('DB_NAME');
    }
  
    public function connect()
    {
        // Create connection
        $conn = new mysqli(
            $this->servername,
            $this->username,
            $this->password,
            $this->database
        );

        // Check connection

        if ($conn->connect_error) {

            die("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    }
}
