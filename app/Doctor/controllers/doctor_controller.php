<?php
require_once __DIR__ . "/../models/db.php";
require_once __DIR__ . "/doctor_validation.php";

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
    $Username        = trim($_POST["username"] ?? "");
    $Password        = $_POST["password"]       ?? "";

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
    $UsernameError        = validateUsername($Username);
    $PasswordError        = validatePassword($Password);

    $isValid = $profileValid && $UsernameError === "" && $PasswordError === "";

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
