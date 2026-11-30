<?php
$host = "localhost";
$port = 3306;
$dbname = "hf971a91a30_db_salonproject";
$username = "hf971a91a30";
$password = "salonproject1025";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to the database. Please try again later.");
}

$conn->set_charset("utf8mb4");
?>