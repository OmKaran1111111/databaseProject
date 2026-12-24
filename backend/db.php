<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "");
if (!$conn->connect_error) { $conn->query("CREATE DATABASE IF NOT EXISTS project"); $conn->select_db("project"); }

if ($conn->connect_error) {
    die(json_encode(["message" => "Database connection failed"]));
}

header("Content-Type: application/json");
?>