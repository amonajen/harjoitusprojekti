<?php
// Database connection, other files include this with require_once

// Errors are checked with if, so mysqli does not throw exceptions
mysqli_report(MYSQLI_REPORT_OFF);

$yhteys = mysqli_connect('localhost', 'root', '', 'finance_tracker');

if (!$yhteys) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($yhteys, 'utf8mb4');

// Finnish time for date()
date_default_timezone_set('Europe/Helsinki');