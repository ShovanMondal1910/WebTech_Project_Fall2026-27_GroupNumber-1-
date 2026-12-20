<?php
session_start();

if(!isset($_SESSION["admin_logged_in"]) || !isset($_SESSION["admin_id"]))
    {
        header("Location: ../Views/adminlogin.php");
        exit();
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") != "POST")
    {
        header("Location: ../Views/admin.php");
        exit();
    }

$Token = $_SESSION["token"] ?? "";
if($Token === "" || !hash_equals($Token, $_POST["token"] ?? ""))
    {
        header("Location: ../Views/admin.php?msg=error");
        exit();
    }

$Id = (int)($_POST["adminId"] ?? 0);

if($Id <= 0)
    {
        header("Location: ../Views/admin.php?msg=error");
        exit();
    }

if($Id === (int)$_SESSION["admin_id"])
    {
        header("Location: ../Views/admin.php?msg=self");
        exit();
    }

require_once __DIR__ . "/../Model/db.php";

$db = new AdminDatabase();

if($db->deleteAdmin($Id))
    {
        header("Location: ../Views/admin.php?msg=deleted");
    }
else
    {
        header("Location: ../Views/admin.php?msg=error");
    }
exit();
?>