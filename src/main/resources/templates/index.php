<?php
// src/main/resources/templates/index.php
require_once 'config/api.php';

// Redirect ke halaman yang sesuai
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/orders.php');
    } else {
        header('Location: guest/index.php');
    }
} else {
    header('Location: guest/index.php');
}
exit();
?>