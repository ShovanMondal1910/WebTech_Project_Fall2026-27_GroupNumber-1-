<?php
require_once __DIR__ . "/../Model/db.php";

function validateFullName($FullName)
{
    if($FullName == "")
        {
            return "Full Name Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateDOB($DOB)
{
    if($DOB == "")
        {
            return "Date of Birth Required";
        }
    if(strtotime($DOB) === false)
        {
            return "Enter a valid date";
        }
    if(strtotime($DOB) > strtotime("-18 years"))
        {
            return "Admin must be at least 18 years old";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Please select a gender";
        }
    if($Gender != "Male" && $Gender != "Female" && $Gender != "Other")
        {
            return "Invalid gender selected";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
        {
            return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
        {
            return "Address Required";
        }
    if(strlen($Address) < 5)
        {
            return "Address must be at least 5 characters";
        }
    return "";
}

function validateDesignation($Designation)
{
    if($Designation == "")
        {
            return "Please select a designation";
        }
    if($Designation != "Super Admin" && $Designation != "Sales Admin" && $Designation != "Hr Admin")
        {
            return "Invalid designation selected";
        }
    return "";
}

function validateManage($Manage)
{
    if(count($Manage) == 0)
        {
            return "Select at least one option";
        }
    foreach($Manage as $item)
        {
            if($item != "Doctors" && $item != "Nurses" && $item != "Patients" && $item != "Reports")
                {
                    return "Invalid option selected";
                }
        }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}


$FullName = $DOB = $Gender = $Phone = $Address = $Designation = "";
$UserName = $Email = $Password = "";
$Manage = [];

$FullNameError = $DOBError = $GenderError = $PhoneError = $AddressError = "";
$DesignationError = $ManageError = "";
$UserNameError = $EmailError = $PasswordError = "";
$Success = "";

if(isset($_POST["checkName"]))
    {
        $FullName = trim($_POST["FullName"] ?? "");
        $FullNameError = validateFullName($FullName);
        echo $FullNameError == "" ? "<span class='ok'>Valid Name</span>" : "<span class='error'>" . htmlspecialchars($FullNameError) . "</span>";
        exit();
    }

if(isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);
        if($UserNameError == "")
            {
                $db = new AdminDatabase();
                if($db->adminExist($UserName, ""))
                    {
                        $UserNameError = "UserName Exist";
                    }
            }
        echo $UserNameError == "" ? "<span class='ok'>User Name Available</span>" : "<span class='error'>" . htmlspecialchars($UserNameError) . "</span>";
        exit();
    }

if(isset($_POST["checkEmail"]))
    {
        $Email = trim($_POST["email"] ?? "");
        $EmailError = validateEmail($Email);
        if($EmailError == "")
            {
                $db = new AdminDatabase();
                if($db->emailExist($Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
            }
        echo $EmailError == "" ? "<span class='ok'>Email Available</span>" : "<span class='error'>" . htmlspecialchars($EmailError) . "</span>";
        exit();
    }


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName    = trim($_POST["FullName"] ?? "");
        $DOB         = $_POST["DOB"] ?? "";
        $Gender      = $_POST["gender"] ?? "";
        $Phone       = trim($_POST["Phone"] ?? "");
        $Address     = trim($_POST["Address"] ?? "");
        $Designation = $_POST["Designation"] ?? "";
        $Manage      = $_POST["manage"] ?? [];
        $UserName    = trim($_POST["username"] ?? "");
        $Email       = trim($_POST["email"] ?? "");
        $Password    = $_POST["password"] ?? "";

        $FullNameError    = validateFullName($FullName);
        $DOBError         = validateDOB($DOB);
        $GenderError      = validateGender($Gender);
        $PhoneError       = validatePhone($Phone);
        $AddressError     = validateAddress($Address);
        $DesignationError = validateDesignation($Designation);
        $ManageError      = validateManage($Manage);
        $UserNameError    = validateUserName($UserName);
        $EmailError       = validateEmail($Email);
        $PasswordError    = validatePassword($Password);

        if($FullNameError == "" && $DOBError == "" && $GenderError == "" && $PhoneError == "" && $AddressError == "" && $DesignationError == "" && $ManageError == "" && $UserNameError == "" && $EmailError == "" && $PasswordError == "")
            {
                $Phone = preg_replace("/^(\+88|88)/", "", $Phone);

                $db = new AdminDatabase();

                if($db->adminExist($UserName, $Email))
                    {
                        $UserNameError = "UserName or Email Already Exist";
                    }
                else if($db->phoneExist($Phone))
                    {
                        $PhoneError = "This phone number is already registered";
                    }
                else if($db->createAdmin($FullName, $DOB, $Gender, $Phone, $Address, $Designation, implode(", ", $Manage), $UserName, $Email, $Password))
                    {
                        header("Location: adminlogin.php");
                        exit();
                    }
                else
                    {
                        $UserNameError = "Registration Failed, try again";
                    }
            }
    }
?>