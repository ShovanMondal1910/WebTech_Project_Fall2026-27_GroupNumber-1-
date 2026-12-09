<?php
if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

if (empty($_SESSION["doctor_logged_in"]))
{
    header("Location: login.php");
    exit();
}
?>
