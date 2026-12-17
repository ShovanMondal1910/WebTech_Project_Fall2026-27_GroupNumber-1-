<?php
require_once __DIR__ . "/../models/db.php";


function validateDoctorName($DoctorName)
{
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $DoctorName))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters).";
    }
    return "";
}

function validateDOB($DOB)
{
    $dobDate = DateTime::createFromFormat("Y-m-d", $DOB);
    if (!$dobDate)
    {
        return "Invalid date format.";
    }
    $age = $dobDate->diff(new DateTime())->y;
    if ($age <= 25)
    {
        return "Doctor must be older than 25 years.";
    }
    return "";
}

function validateGender($Gender)
{
    $allowed = ["Male", "Female", "Other"];
    if (!in_array($Gender, $allowed))
    {
        return "Invalid gender selected.";
    }
    return "";
}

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

function validateAddress($Address)
{
    if (strlen($Address) < 5)
    {
        return "Address must be at least 5 characters.";
    }
    return "";
}

function validateLicenseNo($LicenseNo)
{
    if (!preg_match("/^[A-Za-z0-9\-\/]{3,30}$/", $LicenseNo))
    {
        return "License number must be 3-30 alphanumeric characters.";
    }
    return "";
}

function validateSpecialization($Specialization)
{
    $allowed = [
        "General Physician", "Cardiology", "Dermatology", "Pediatrics",
        "Orthopedics", "Neurology", "Gynecology & Obstetrics", "ENT",
        "Ophthalmology", "Psychiatry", "Gastroenterology", "Dentistry"
    ];
    if (!in_array($Specialization, $allowed))
    {
        return "Invalid specialization selected.";
    }
    return "";
}

function validateQualification($Qualification)
{
    if (strlen($Qualification) < 2)
    {
        return "Qualification must be at least 2 characters.";
    }
    return "";
}

function validateDesignation($Designation)
{
    $allowed = [
        "Medical Officer", "Resident Physician", "Consultant",
        "Senior Consultant", "Assistant Professor", "Associate Professor", "Professor"
    ];
    if (!in_array($Designation, $allowed))
    {
        return "Invalid designation selected.";
    }
    return "";
}

function validateVisitingDays($VisitingDays)
{
    $allowed = ["Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];
    if (empty($VisitingDays))
    {
        return "Please select at least one visiting day.";
    }
    foreach ($VisitingDays as $day)
    {
        if (!in_array($day, $allowed))
        {
            return "Invalid visiting day selected.";
        }
    }
    return "";
}

function validateVisitingHours($VisitingHours)
{
    if (strlen($VisitingHours) < 3)
    {
        return "Enter a valid visiting hours range (e.g., 05:00 PM - 09:00 PM).";
    }
    return "";
}

function validateConsultationFee($ConsultationFee)
{
    if (!is_numeric($ConsultationFee) || (int)$ConsultationFee < 0)
    {
        return "Consultation fee must be a non-negative number.";
    }
    return "";
}

function validateUsername($Username)
{
    if (!preg_match("/^[a-zA-Z0-9_]{4,30}$/", $Username))
    {
        return "Username must be 4-30 characters and contain only letters, numbers or underscores.";
    }
    return "";
}

function validatePassword($Password)
{
    if (strlen($Password) < 6)
    {
        return "Password must be at least 6 characters.";
    }
    return "";
}



$DoctorName = $DOB = $Gender = $Phone = $Email = $Address = $LicenseNo = $Specialization = $Qualification = $Designation = $VisitingHours = $ConsultationFee = $Username = $Password = "";
$VisitingDays       = [];
$DoctorNameError = $DOBError = $GenderError = $PhoneError = $EmailError = $AddressError = $LicenseError = $SpecializationError = $QualificationError = $DesignationError = $VisitingDaysError = $VisitingHoursError = $FeeError = $UsernameError = $PasswordError = "";


if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["checkUser"]))
{
    $Username = trim($_POST["username"] ?? "");
    if ($Username === "")
    {
        echo "";
        exit();
    }

    $UsernameError = validateUsername($Username);
    if ($UsernameError === "")
    {
        $db = new Database();
        if ($db->usernameExist($Username))
        {
            $UsernameError = "Username already exists. Please choose a different one.";
        }
    }

    echo $UsernameError === ""
        ? "<span class='ok'>Username available</span>"
        : "<span class='Errors'>" . htmlspecialchars($UsernameError) . "</span>";
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $DoctorName      = trim($_POST["doctorName"]       ?? "");
    $DOB             = trim($_POST["dob"]              ?? "");
    $Gender          = trim($_POST["gender"]           ?? "");
    $Phone           = trim($_POST["phone"]            ?? "");
    $Email           = trim($_POST["email"]            ?? "");
    $Address         = trim($_POST["address"]          ?? "");
    $LicenseNo       = trim($_POST["licenseNo"]        ?? "");
    $Specialization  = trim($_POST["specialization"]   ?? "");
    $Qualification   = trim($_POST["qualification"]    ?? "");
    $Designation     = trim($_POST["designation"]      ?? "");
    $VisitingDays    = (isset($_POST["visitingDays"]) && is_array($_POST["visitingDays"])) ? $_POST["visitingDays"] : [];
    $VisitingHours   = trim($_POST["visitingHours"]    ?? "");
    $ConsultationFee = trim($_POST["consultationFee"]  ?? "");
    $Username        = trim($_POST["username"]         ?? "");
    $Password        = $_POST["password"]              ?? "";

    $DoctorNameError      = validateDoctorName($DoctorName);
    $DOBError             = validateDOB($DOB);
    $GenderError          = validateGender($Gender);
    $PhoneError           = validatePhone($Phone);
    $EmailError           = validateEmail($Email);
    $AddressError         = validateAddress($Address);
    $LicenseError         = validateLicenseNo($LicenseNo);
    $SpecializationError  = validateSpecialization($Specialization);
    $QualificationError   = validateQualification($Qualification);
    $DesignationError     = validateDesignation($Designation);
    $VisitingDaysError    = validateVisitingDays($VisitingDays);
    $VisitingHoursError   = validateVisitingHours($VisitingHours);
    $FeeError             = validateConsultationFee($ConsultationFee);
    $UsernameError        = validateUsername($Username);
    $PasswordError        = validatePassword($Password);

    $isValid = $DoctorNameError === "" && $DOBError === "" && $GenderError === "" && $PhoneError === "" && $EmailError === "" && $AddressError === "" && $LicenseError === "" && $SpecializationError === "" && $QualificationError === "" &&$DesignationError === "" && $VisitingDaysError === "" && $VisitingHoursError === "" &&$FeeError === "" && $UsernameError === "" && $PasswordError === "";

    if ($isValid)
    {
        $db = new Database();

        if ($db->usernameExist($Username))
        {
            $UsernameError = "Username already exists. Please choose a different one.";
        }
        else if ($db->createDoctor($DoctorName, $DOB, $Gender, $Phone, $Email, $Address,$LicenseNo, $Specialization, $Qualification, $Designation,$VisitingDays, $VisitingHours, $ConsultationFee, $Username, $Password))
        {
            if (session_status() === PHP_SESSION_NONE)
            {
                session_start();
            }
            $_SESSION["flash_message"] = "Doctor registered successfully. Please login.";
            header("Location: login.php");
            exit();
        }
        else
        {
            $UsernameError = "Registration failed. Email or license number may already exist.";
        }
    }
}
?>
