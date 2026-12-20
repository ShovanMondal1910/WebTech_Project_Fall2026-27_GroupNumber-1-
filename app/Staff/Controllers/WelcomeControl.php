<?php
require_once __DIR__ . "/../Model/Staff_Model.php";

session_start();

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("Location: Staff_Login.php");
    exit;
}

$staffName = $_SESSION["name"] ?? $_SESSION["username"] ?? "Staff";
?>
