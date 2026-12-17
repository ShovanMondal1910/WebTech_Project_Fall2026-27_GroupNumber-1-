<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";
require_once __DIR__ . "/doctor_validation.php";

$SearchPhone = "";
$DoctorName  = $DOB = $Gender = $Phone = $Email = $Address = $LicenseNo = $Specialization = $Qualification = $Designation = $VisitingHours = $ConsultationFee = "";
$VisitingDays = [];

$SearchPhoneError = "";
$DoctorNameError  = $DOBError = $GenderError = $PhoneError = $EmailError = $AddressError = $LicenseError = $SpecializationError = $QualificationError = $DesignationError = $VisitingDaysError = $VisitingHoursError = $FeeError = "";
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
        . $doctor["dob"] . "|"
        . $doctor["gender"] . "|"
        . $doctor["phone"] . "|"
        . $doctor["email"] . "|"
        . str_replace(["|", "\r", "\n"], [" ", " ", " "], $doctor["address"]) . "|"
        . $doctor["licenseNo"] . "|"
        . $doctor["specialization"] . "|"
        . $doctor["degree"] . "|"
        . $doctor["designation"] . "|"
        . $doctor["visitingDays"] . "|"
        . $doctor["visitingHours"] . "|"
        . $doctor["consultationFee"];
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $SearchPhone = trim($_POST["searchPhone"] ?? "");

    $input           = extractDoctorProfileInput($_POST);
    $DoctorName      = $input["doctorName"];
    $DOB             = $input["dob"];
    $Gender          = $input["gender"];
    $Phone           = $input["phone"];
    $Email           = $input["email"];
    $Address         = $input["address"];
    $LicenseNo       = $input["licenseNo"];
    $Specialization  = $input["specialization"];
    $Qualification   = $input["qualification"];
    $Designation     = $input["designation"];
    $VisitingDays    = $input["visitingDays"];
    $VisitingHours   = $input["visitingHours"];
    $ConsultationFee = $input["consultationFee"];

    $SearchPhoneError = validatePhone($SearchPhone);

    [$errors, $profileValid] = validateDoctorProfile($input);
    $DoctorNameError      = $errors["doctorName"];
    $DOBError             = $errors["dob"];
    $GenderError          = $errors["gender"];
    $PhoneError           = $errors["phone"];
    $EmailError           = $errors["email"];
    $AddressError         = $errors["address"];
    $LicenseError         = $errors["licenseNo"];
    $SpecializationError  = $errors["specialization"];
    $QualificationError   = $errors["qualification"];
    $DesignationError     = $errors["designation"];
    $VisitingDaysError    = $errors["visitingDays"];
    $VisitingHoursError   = $errors["visitingHours"];
    $FeeError             = $errors["consultationFee"];

    if ($SearchPhoneError === "" && $profileValid)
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
        else if ($db->licenseExists($LicenseNo, $SearchPhone))
        {
            $LicenseError = "License number already belongs to another doctor.";
        }
        else if ($db->updateDoctor(
            $SearchPhone,
            $DoctorName,
            $DOB,
            $Gender,
            $Phone,
            $Email,
            $Address,
            $LicenseNo,
            $Specialization,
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
