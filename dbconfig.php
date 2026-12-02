<?php
// Show errors during development. Remove these 2 lines on a production (live) server.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Errors are thrown as exceptions, so they won't be silently hidden
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database name matches the SQL file (lowercase)
$con = mysqli_connect("localhost", "root", "", "testdata");
mysqli_set_charset($con, "utf8mb4");
