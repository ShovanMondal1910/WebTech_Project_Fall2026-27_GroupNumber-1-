<?php
require_once __DIR__ . "/../models/db.php";

if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

function validateLoginUsername($Username)
{
    if ($Username === "")
    {
        return "Username is required.";
    }
    return "";
}

function validateLoginPassword($Password)
{
    if ($Password === "")
    {
        return "Password is required.";
    }
    if (strlen($Password) < 3)
    {
        return "Password must be at least 3 characters.";
    }
    return "";
}

$Username      = "";
$Password      = "";
$UsernameError = "";
$PasswordError = "";
$FlashMessage  = "";
$Remember      = false;

if (!empty($_SESSION["flash_message"]))
{
    $FlashMessage = $_SESSION["flash_message"];
    unset($_SESSION["flash_message"]);
}

if (isset($_COOKIE["remember_doctor"]))
{
    $Username = $_COOKIE["remember_doctor"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $Username = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UsernameError = validateLoginUsername($Username);
    $PasswordError = validateLoginPassword($Password);

    if ($UsernameError === "" && $PasswordError === "")
    {
        $db   = new Database();
        $user = $db->loginDoctor($Username, $Password);

        if ($user)
        {
            $_SESSION["doctor_logged_in"] = true;
            $_SESSION["doctor_userId"]    = $user["userId"];
            $_SESSION["doctor_username"]  = $user["username"];

            if ($Remember)
            {
                setcookie("remember_doctor", $Username, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_doctor", "", time() - 86400, "/");
            }

            header("Location: doctor_dashboard.php");
            exit();
        }
        else
        {
            $PasswordError = "Invalid username or password.";
        }
    }
}
?>
