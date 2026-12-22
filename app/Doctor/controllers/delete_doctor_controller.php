<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";

function validatePhone($Phone)
{
    if (!preg_match("/^01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi phone number (e.g., 017xxxxxxxx).";
    }
    return "";
}

$SearchPhone      = "";
$SearchPhoneError = "";
$SuccessMessage   = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["searchDoctor"]))
{
    $phone    = trim($_POST["phone"] ?? "");
    $phoneErr = validatePhone($phone);

    if ($phoneErr !== "")
    {
        echo "<span class='Errors'>" . htmlspecialchars($phoneErr) . "</span>";
        exit();
    }

    $db     = new Database();
    $doctor = $db->getDoctorByPhone($phone);

    if (!$doctor)
    {
        echo "<span class='Errors'>No doctor found with this phone number.</span>";
        exit();
    }

    echo "<span class='ok'>Doctor found: " . htmlspecialchars($doctor["name"]) . " (" . htmlspecialchars($doctor["email"]) . ")</span>";
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $SearchPhone      = trim($_POST["searchPhone"] ?? "");
    $SearchPhoneError = validatePhone($SearchPhone);

    if ($SearchPhoneError == "")
    {
        $db = new Database();

        if (!$db->getDoctorByPhone($SearchPhone))
        {
            $SearchPhoneError = "No doctor found with this phone number.";
        }
        else if ($db->deleteDoctorByPhone($SearchPhone))
        {
            $SuccessMessage = "Doctor deleted successfully.";
            $SearchPhone    = "";
        }
        else
        {
            $SearchPhoneError = "Failed to delete doctor.";
        }
    }
}
?>
