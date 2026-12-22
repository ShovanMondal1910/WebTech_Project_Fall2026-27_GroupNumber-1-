<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Please follow the rules";
        }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$LoginError = "";
$Remember = false;

if(isset($_COOKIE["remember_admin"]))
    {
        $UserName = $_COOKIE["remember_admin"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);

        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new AdminDatabase();
                $Admin = $db->loginAdmin($UserName, $Password);

                if($Admin)
                    {
                        session_regenerate_id(true);
                        $_SESSION["admin_logged_in"] = true;
                        $_SESSION["admin_id"]        = $Admin["adminId"];
                        $_SESSION["admin_username"]  = $Admin["username"];
                        $_SESSION["admin_name"]      = $Admin["name"];
                        $_SESSION["admin_role"]      = $Admin["designation"];

                        if($Remember)
                            {
                                setcookie("remember_admin", $UserName, time() + 86400, "/");
                            }
                        else
                            {
                                setcookie("remember_admin", "", time() - 86400, "/");
                            }

                        header("Location: admin.php");
                        exit();
                    }
                else
                    {
                        $LoginError = "Invalid Username or Password";
                    }
            }
    }
?>