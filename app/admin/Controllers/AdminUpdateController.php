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

function validateFullName($FullName)
{
    if($FullName == "")
        {
            return "Full Name Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

$db = new AdminDatabase();

$Id = (int)($_GET["id"] ?? $_POST["adminId"] ?? 0);
$Admin = $db->getAdminById($Id);

if($Admin === null)
    {
        header("Location: admin.php?msg=notfound");
        exit();
    }

$FullName = $Admin["name"];
$FullNameError = "";
$FormError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Token = $_SESSION["token"] ?? "";
        if($Token === "" || !hash_equals($Token, $_POST["token"] ?? ""))
            {
                die("Invalid request");
            }

        $FullName = trim($_POST["FullName"] ?? "");
        $FullNameError = validateFullName($FullName);

        if($FullNameError == "")
            {
                if($db->updateAdminName($Id, $FullName))
                    {
                        if($Id === (int)$_SESSION["admin_id"])
                            {
                                $_SESSION["admin_name"] = $FullName;
                            }
                        header("Location: admin.php?msg=updated");
                        exit();
                    }
                else
                    {
                        $FormError = "Update failed, try again";
                    }
            }
    }
?>