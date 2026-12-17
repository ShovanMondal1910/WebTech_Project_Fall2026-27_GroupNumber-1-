<?php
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
    if (!$dobDate || $dobDate->format("Y-m-d") !== $DOB)
    {
        return "Invalid date format.";
    }
    $today = new DateTime("today");
    if ($dobDate > $today)
    {
        return "Date of birth cannot be in the future.";
    }
    $age = $dobDate->diff($today)->y;
    if ($age <= 25)
    {
        return "Doctor must be older than 25 years.";
    }
    return "";
}

function validateGender($Gender)
{
    $allowed = ["Male", "Female", "Other"];
    if (!in_array($Gender, $allowed, true))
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
    if (!in_array($Specialization, $allowed, true))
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
    if (!in_array($Designation, $allowed, true))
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
        if (!in_array($day, $allowed, true))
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
    if (!preg_match("/^\d+$/", (string)$ConsultationFee))
    {
        return "Consultation fee must be a non-negative whole number.";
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

function extractDoctorProfileInput($source)
{
    return [
        "doctorName"      => trim($source["doctorName"]      ?? ""),
        "dob"             => trim($source["dob"]             ?? ""),
        "gender"          => trim($source["gender"]          ?? ""),
        "phone"           => trim($source["phone"]           ?? ""),
        "email"           => trim($source["email"]           ?? ""),
        "address"         => trim($source["address"]         ?? ""),
        "licenseNo"       => trim($source["licenseNo"]       ?? ""),
        "specialization"  => trim($source["specialization"]  ?? ""),
        "qualification"   => trim($source["qualification"]   ?? ""),
        "designation"     => trim($source["designation"]     ?? ""),
        "visitingDays"    => (isset($source["visitingDays"]) && is_array($source["visitingDays"])) ? $source["visitingDays"] : [],
        "visitingHours"   => trim($source["visitingHours"]   ?? ""),
        "consultationFee" => trim($source["consultationFee"] ?? "")
    ];
}

function validateDoctorProfile($data)
{
    $errors = [
        "doctorName"      => validateDoctorName($data["doctorName"]),
        "dob"             => validateDOB($data["dob"]),
        "gender"          => validateGender($data["gender"]),
        "phone"           => validatePhone($data["phone"]),
        "email"           => validateEmail($data["email"]),
        "address"         => validateAddress($data["address"]),
        "licenseNo"       => validateLicenseNo($data["licenseNo"]),
        "specialization"  => validateSpecialization($data["specialization"]),
        "qualification"   => validateQualification($data["qualification"]),
        "designation"     => validateDesignation($data["designation"]),
        "visitingDays"    => validateVisitingDays($data["visitingDays"]),
        "visitingHours"   => validateVisitingHours($data["visitingHours"]),
        "consultationFee" => validateConsultationFee($data["consultationFee"])
    ];

    foreach ($errors as $error)
    {
        if ($error !== "")
        {
            return [$errors, false];
        }
    }

    return [$errors, true];
}
?>
