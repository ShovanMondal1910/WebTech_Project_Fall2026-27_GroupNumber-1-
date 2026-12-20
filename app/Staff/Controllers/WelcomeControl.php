<?php
require_once __DIR__ . "/authcheck.php";
require_once __DIR__ . "/../Model/Staff_Model.php";

$staffName = $_SESSION["name"] ?? $_SESSION["username"] ?? "Staff";
?>
