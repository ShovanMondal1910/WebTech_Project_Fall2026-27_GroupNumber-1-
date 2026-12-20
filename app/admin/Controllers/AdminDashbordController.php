<?php
session_start();

if(!isset($_SESSION["admin_logged_in"]) || !isset($_SESSION["admin_id"]))
    {
        header("Location: adminlogin.php");
        exit();
    }

require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["token"]))
    {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

$Keyword = trim($_GET["search"] ?? "");

$db = new AdminDatabase();
$Admins = $db->getAllAdmins($Keyword);

$Msg = $_GET["msg"] ?? "";
$Message = "";
$MessageClass = "success";

if($Msg == "updated")
    {
        $Message = "Admin name updated successfully";
    }
if($Msg == "deleted")
    {
        $Message = "Admin deleted successfully";
    }
if($Msg == "self")
    {
        $Message = "You cannot delete your own account";
        $MessageClass = "error";
    }
if($Msg == "notfound")
    {
        $Message = "Admin not found";
        $MessageClass = "error";
    }
if($Msg == "error")
    {
        $Message = "Something went wrong. Please try again.";
        $MessageClass = "error";
    }
?>