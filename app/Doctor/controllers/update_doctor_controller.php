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

function validateEmail($Email)
{
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address (e.g., name@example.com).";
    }
    return "";
}

function validateConsultationFee($ConsultationFee)
{
    if (!preg_match("/^\d+$/", (string)$ConsultationFee))
    {
        return "Consultation fee must be a non-negative whole number.";
    }
    return "";
}

$SearchPhone = $Phone = $Email = $ConsultationFee = "";
$SearchPhoneError = $PhoneError = $EmailError = $FeeError = "";
$SuccessMessage = $GeneralError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["searchDoctor"]))
{
    $SearchPhone = trim($_POST["phone"] ?? "");
    $phoneErr    = validatePhone($SearchPhone);

    if ($phoneErr !== "")
    {
        echo "ERROR|" . $phoneErr;
        exit();
    }

    $db     = new Database();
    $doctor = $db->getDoctorByPhone($SearchPhone);

    if (!$doctor)
    {
        echo "ERROR|No doctor found with this phone number.";
        exit();
    }

    echo "OK|" . implode("|", [$doctor["phone"],$doctor["email"],$doctor["consultationFee"]]);
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $SearchPhone     = trim($_POST["searchPhone"]     ?? "");
    $Phone           = trim($_POST["phone"]           ?? "");
    $Email           = trim($_POST["email"]           ?? "");
    $ConsultationFee = trim($_POST["consultationFee"] ?? "");

    $SearchPhoneError = validatePhone($SearchPhone);
    $PhoneError       = validatePhone($Phone);
    $EmailError       = validateEmail($Email);
    $FeeError         = validateConsultationFee($ConsultationFee);

    if ($SearchPhoneError == "" && $PhoneError == "" && $EmailError == "" && $FeeError == "")
    {
        $db = new Database();

        if (!$db->getDoctorByPhone($SearchPhone))
        {
            $SearchPhoneError = "No doctor found with this phone number.";
        }
        else if ($db->phoneExists($Phone, $SearchPhone))
        {
            $PhoneError = "Phone number already belongs to another doctor.";
        }
        else if ($db->emailExists($Email, $SearchPhone))
        {
            $EmailError = "Email address already belongs to another doctor.";
        }
        else if ($db->updateDoctor($SearchPhone, $Phone, $Email, $ConsultationFee))
        {
            $SuccessMessage = "Doctor information updated successfully.";
            $SearchPhone    = $Phone;
        }
        else
        {
            $GeneralError = "Update failed. Please try again.";
        }
    }
}
?>
