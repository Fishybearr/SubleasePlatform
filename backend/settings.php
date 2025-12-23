<?php
// backend/settings.php

// DB credentials – same ones you're using elsewhere
$DB_HOST = "localhost";
$DB_USER = "phpmyadmin";
$DB_PASS = "password";
$DB_NAME = "cse442_2025_fall_team_d_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "ok"    => false,
        "error" => "db_connection_failed",
        "details" => $conn->connect_error,
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
