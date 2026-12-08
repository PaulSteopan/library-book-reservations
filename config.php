<?php
// All settings in one place (no hard-coding in the other pages)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "LibraryDb";
$site_title = "City Library";
$per_page = 5;

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    exit("Database connection failed: " . htmlentities($conn->connect_error));
}
?>
