<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";

$Search  = trim($_GET["search"] ?? "");
$db      = new Database();
$Doctors = $db->getAllDoctors($Search);
?>
