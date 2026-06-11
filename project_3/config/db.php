<?php

$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "project_3";

try {
    $connection = new mysqli($host, $username, $password, $database);
    if($connection->connect_error){
        die("Connection failed: " . $connection->connect_error);
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
