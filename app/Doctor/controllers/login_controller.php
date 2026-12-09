<?php
require_once __DIR__ . "/../models/db.php";

if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

function validateLoginEmail($Email)
{
    if ($Email === "")
    {
        return "Email is required.";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address (e.g., name@example.com).";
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

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$FlashMessage = "";
$Remember = false;

if (!empty($_SESSION["flash_message"]))
{
    $FlashMessage = $_SESSION["flash_message"];
    unset($_SESSION["flash_message"]);
}

if (isset($_COOKIE["remember_doctor"]))
{
    $Email = $_COOKIE["remember_doctor"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateLoginEmail($Email);
    $PasswordError = validateLoginPassword($Password);

    if ($EmailError === "" && $PasswordError === "")
    {
        $db = new Database();
        $user = $db->loginDoctorByEmail($Email, $Password);

        if ($user)
        {
            $_SESSION["doctor_logged_in"] = true;
            $_SESSION["doctor_email"]     = $Email;
            $_SESSION["doctor_userId"]    = $user["userId"];
            $_SESSION["doctor_username"]  = $user["username"];

            if ($Remember)
            {
                setcookie("remember_doctor", $Email, time() + 86400, "/");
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
            $PasswordError = "Invalid email or password.";
        }
    }
}
?>
