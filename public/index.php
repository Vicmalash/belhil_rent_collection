<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once __DIR__ . '/../includes/db.php';
include_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

include_once __DIR__ . '/../views/dashboard.php';
?>