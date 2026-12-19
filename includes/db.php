<?php
// db.php - connects to MySQL and holds two small helper functions.
// Every page includes this file first.

session_start(); // needed for the admin login

$host   = "sql306.infinityfree.com";
$user   = "if0_43736476";         
$pass   = "taE4zrUkMKJg";
$dbname = "if0_43736476_supper_club";


$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// e() = "escape". Use it whenever we print data into HTML (prevents XSS attacks).
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Put this at the top of every admin page.
// Visitors who are not logged in are sent to the login page.
function require_admin() {
    if (!isset($_SESSION["admin_logged_in"])) {
        header("Location: login.php");
        exit;
    }
}
