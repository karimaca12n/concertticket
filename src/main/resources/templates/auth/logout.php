<?php
require_once '../config/api.php';

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to home page
header('Location: ../guest/index.php');
exit();
?>