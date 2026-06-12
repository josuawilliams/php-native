<?php

session_start();
include "../config/db.php";
if(!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: dashboard.php");
}

$id = $_GET['id'];
$query = "DELETE FROM events WHERE id = ?";
$query = $connection->prepare($query);
$query->execute([$id]);
header("Location: dashboard.php");

?>