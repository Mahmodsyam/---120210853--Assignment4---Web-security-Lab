<?php
session_start();

/*
 access control should NOT depend on URL parameters.
 The user role must be checked using session variables.
*/

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    die("Access Denied");
}

// Get report type from URL
$reportType = $_GET['type'];

/*
 If a normal user tries to access admin report
 by changing the URL parameter, access must be denied.
*/
if ($reportType === "admin" && $_SESSION['role'] !== "admin") {
    die("Unauthorized Access");
}

// Display reports based on user role
if ($reportType === "admin") {
    echo "This is Admin Report";
} else {
    echo "This is User Report";
}
?>
