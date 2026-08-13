<?php
ob_start();
session_start();

// Logout handler
if (isset($_GET["action"]) && $_GET["action"] === "logout") {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Protection check
if (empty($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
?>
