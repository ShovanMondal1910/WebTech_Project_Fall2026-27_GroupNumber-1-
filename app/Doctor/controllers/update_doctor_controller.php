<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";
require_once __DIR__ . "/doctor_validation.php";

$SearchPhone = "";
$DoctorName  = $Phone = $Email = $Address = $Qualification = $Designation = $VisitingHours = $ConsultationFee = "";
$VisitingDays = [];

$SearchPhoneError = "";
$DoctorNameError  = $PhoneError = $EmailError = $AddressError = $QualificationError = $DesignationError = $VisitingDaysError = $VisitingHoursError = $FeeError = "";
$SuccessMessage   = "";
$GeneralError     = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["searchDoctor"]))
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

    echo "OK|"
        . $doctor["name"] . "|"
        . $doctor["phone"] . "|"
        . $doctor["email"] . "|"
        . str_replace(["|", "\r", "\n"], [" ", " ", " "], $doctor["address"]) . "|"
        . $doctor["degree"] . "|"
        . $doctor["designation"] . "|"
        . $doctor["visitingDays"] . "|"
        . $doctor["visitingHours"] . "|"
        . $doctor["consultationFee"];
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $SearchPhone     = trim($_POST["searchPhone"]     ?? "");
    $DoctorName      = trim($_POST["doctorName"]      ?? "");
    $Phone           = trim($_POST["phone"]           ?? "");
    $Email           = trim($_POST["email"]           ?? "");
    $Address         = trim($_POST["address"]         ?? "");
    $Qualification   = trim($_POST["qualification"]   ?? "");
    $Designation     = trim($_POST["designation"]     ?? "");
    $VisitingDays    = (isset($_POST["visitingDays"]) && is_array($_POST["visitingDays"])) ? $_POST["visitingDays"] : [];
    $VisitingHours   = trim($_POST["visitingHours"]   ?? "");
    $ConsultationFee = trim($_POST["consultationFee"] ?? "");

    $SearchPhoneError   = validatePhone($SearchPhone);
    $DoctorNameError    = validateDoctorName($DoctorName);
    $PhoneError         = validatePhone($Phone);
    $EmailError         = validateEmail($Email);
    $AddressError       = validateAddress($Address);
    $QualificationError = validateQualification($Qualification);
    $DesignationError   = validateDesignation($Designation);
    $VisitingDaysError  = validateVisitingDays($VisitingDays);
    $VisitingHoursError = validateVisitingHours($VisitingHours);
    $FeeError           = validateConsultationFee($ConsultationFee);

    $editableValid = $DoctorNameError === "" && $PhoneError === "" && $EmailError === "" &&
                     $AddressError === "" && $QualificationError === "" && $DesignationError === "" &&
                     $VisitingDaysError === "" && $VisitingHoursError === "" && $FeeError === "";

    if ($SearchPhoneError === "" && $editableValid)
    {
        $db       = new Database();
        $existing = $db->getDoctorByPhone($SearchPhone);

        if (!$existing)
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
        else if ($db->updateDoctor(
            $SearchPhone,
            $DoctorName,
            $Phone,
            $Email,
            $Address,
            $Qualification,
            $Designation,
            $VisitingDays,
            $VisitingHours,
            $ConsultationFee
        ))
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
