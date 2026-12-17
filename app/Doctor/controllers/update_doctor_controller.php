<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";
require_once __DIR__ . "/doctor_validation.php";

$SearchPhone = $Phone = $Email = $ConsultationFee = "";
$SearchPhoneError = $PhoneError = $EmailError = $FeeError = "";
$SuccessMessage = $GeneralError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST")
{
    return;
}

$db = new Database();

// Handle AJAX doctor lookup by phone number
if (isset($_POST["searchDoctor"]))
{
    $SearchPhone = trim($_POST["phone"] ?? "");
    $phoneErr    = validatePhone($SearchPhone);

    if ($phoneErr !== "")
    {
        echo "ERROR|" . $phoneErr;
        exit();
    }

    $doctor = $db->getDoctorByPhone($SearchPhone);
    if (!$doctor)
    {
        echo "ERROR|No doctor found with this phone number.";
        exit();
    }

    echo "OK|" . implode("|", [
        $doctor["phone"],
        $doctor["email"],
        $doctor["consultationFee"]
    ]);
    exit();
}

// Handle doctor update form submission
$SearchPhone     = trim($_POST["searchPhone"]     ?? "");
$Phone           = trim($_POST["phone"]           ?? "");
$Email           = trim($_POST["email"]           ?? "");
$ConsultationFee = trim($_POST["consultationFee"] ?? "");

$SearchPhoneError = validatePhone($SearchPhone);
$PhoneError       = validatePhone($Phone);
$EmailError       = validateEmail($Email);
$FeeError         = validateConsultationFee($ConsultationFee);

if (array_filter([$SearchPhoneError, $PhoneError, $EmailError, $FeeError]))
{
    return;
}

if (!$db->getDoctorByPhone($SearchPhone))
{
    $SearchPhoneError = "No doctor found with this phone number.";
    return;
}

if ($db->phoneExists($Phone, $SearchPhone))
{
    $PhoneError = "Phone number already belongs to another doctor.";
    return;
}

if ($db->emailExists($Email, $SearchPhone))
{
    $EmailError = "Email address already belongs to another doctor.";
    return;
}

if ($db->updateDoctor($SearchPhone, $Phone, $Email, $ConsultationFee))
{
    $SuccessMessage = "Doctor information updated successfully.";
    $SearchPhone    = $Phone;
}
else
{
    $GeneralError = "Update failed. Please try again.";
}
?>
