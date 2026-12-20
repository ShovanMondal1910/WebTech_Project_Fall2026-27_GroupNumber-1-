<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION["staff_logged_in"])) {
    header("Location: Staff_Login.php");
    exit();
}
?>
