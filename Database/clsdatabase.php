<?php

define("HOST", "localhost");
define("MYSQL_USER", "root");
define("PASSWORD", "");
define("MYSQL_DB", "lrtlogis_bill");

class database
{
    protected $conn;

    function __construct()
    {
        $this->conn = mysqli_connect(HOST, MYSQL_USER, PASSWORD, MYSQL_DB);

        if (!$this->conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Set charset to prevent encoding issues
        mysqli_set_charset($this->conn, "utf8");
    }

    // Get connection for use in child classes
    protected function getConnection()
    {
        return $this->conn;
    }

    // Close connection
    function __destruct()
    {
        if ($this->conn) {
            mysqli_close($this->conn);
        }
    }
}
?>