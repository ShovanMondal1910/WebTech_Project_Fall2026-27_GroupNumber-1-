<?php
require_once __DIR__ . "/../Model/Staff_Model.php";

session_start();


$DesignationList = array("Receptionist", "Nurse", "Guard", "Cleaner", "Technician", "Assistant", "Pharmacist", "Security Guard");
$ShiftList = array("Morning", "Afternoon", "Evening", "Night");


function validateName($Name)
{
    if($Name == "")
    {
        return "Name Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validateDob($Dob)
{
    if($Dob == "")
    {
        return "Date of Birth Required";
    }
    $date = DateTime::createFromFormat("Y-m-d", $Dob);
    if(!$date || $date->format("Y-m-d") != $Dob)
    {
        return "Enter a valid date";
    }
    $today = new DateTime();
    if($date > $today)
    {
        return "Date of Birth cannot be in the future";
    }
    if($date->diff($today)->y < 18)
    {
        return "Staff must be at least 18 years old";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Select a gender";
    }
    if($Gender != "Male" && $Gender != "Female")
    {
        return "Invalid gender";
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

function validateDepartment($Department)
{
    if($Department == "")
    {
        return "Department Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z &]{1,29}$/", $Department))
    {
        return "Department must contain only letters, spaces or & (2-30 characters)";
    }
    return "";
}

function validateDesignation($Designation, $DesignationList)
{
    if($Designation == "" || $Designation == "blank")
    {
        return "Select a designation";
    }
    if(!in_array($Designation, $DesignationList))
    {
        return "Invalid designation";
    }
    return "";
}

function validateShift($Shift, $ShiftList)
{
    if(count($Shift) == 0)
    {
        return "Select at least one shift";
    }
    foreach($Shift as $s)
    {
        if(!in_array($s, $ShiftList))
        {
            return "Invalid shift";
        }
    }
    return "";
}

function validateSalary($Salary)
{
    if($Salary == "")
    {
        return "Salary Required";
    }
    if(!is_numeric($Salary))
    {
        return "Salary must be a number";
    }
    if($Salary <= 0)
    {
        return "Salary must be greater than 0";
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
    
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }
    if($Password != $ConfirmPassword)
    {
        return "Passwords do not match";
    }
    return "";
}


$Page = $Page ?? "";

$Name = $Dob = $Gender = $Phone = "";
$Department = $Designation = $Salary = "";
$UserName = $Email = $Password = $ConfirmPassword = "";
$Shift = array();

$NameError = $DobError = $GenderError = $PhoneError = "";
$DepartmentError = $DesignationError = $ShiftError = $SalaryError = "";
$UserNameError = $EmailError = $PasswordError = $ConfirmPasswordError = "";
$LoginError = "";


// ---------- AJAX Check (Name, Username, Email) ----------
if(isset($_POST["checkName"]))
{
    $Name = trim($_POST["name"] ?? "");
    $NameError = validateName($Name);
    echo $NameError == "" ? "<span class='ok'>Name Valid</span>" : "<span class='error'>" . $NameError . "</span>";
    exit();
}

if(isset($_POST["checkUser"]))
{
    $UserName = trim($_POST["username"] ?? "");
    $UserNameError = validateUserName($UserName);
    if($UserNameError == "")
    {
        $db = new Database();
        if($db->usernameExist($UserName))
        {
            $UserNameError = "UserName Exist";
        }
    }
    echo $UserNameError == "" ? "<span class='ok'>User Name Available</span>" : "<span class='error'>" . $UserNameError . "</span>";
    exit();
}

if(isset($_POST["checkEmail"]))
{
    $Email = trim($_POST["email"] ?? "");
    $EmailError = validateEmail($Email);
    if($EmailError == "")
    {
        $db = new Database();
        if($db->emailExist($Email))
        {
            $EmailError = "Email Exist";
        }
    }
    echo $EmailError == "" ? "<span class='ok'>Email Available</span>" : "<span class='error'>" . $EmailError . "</span>";
    exit();
}


if($Page == "register" && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["name"] ?? "");
    $Dob = trim($_POST["dob"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $Phone = trim($_POST["phone"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $Designation = $_POST["designation"] ?? "";
    $Shift = $_POST["shift"] ?? array();
    $Salary = trim($_POST["salary"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";

    if(!is_array($Shift))
    {
        $Shift = array();
    }

    $NameError = validateName($Name);
    $DobError = validateDob($Dob);
    $GenderError = validateGender($Gender);
    $PhoneError = validatePhone($Phone);
    $DepartmentError = validateDepartment($Department);
    $DesignationError = validateDesignation($Designation, $DesignationList);
    $ShiftError = validateShift($Shift, $ShiftList);
    $SalaryError = validateSalary($Salary);
    $UserNameError = validateUserName($UserName);
    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

    if($NameError == "" && $DobError == "" && $GenderError == "" && $PhoneError == ""
        && $DepartmentError == "" && $DesignationError == "" && $ShiftError == "" && $SalaryError == ""
        && $UserNameError == "" && $EmailError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new Database();
        if($db->usernameExist($UserName))
        {
            $UserNameError = "Username Already Exist";
        }
        else if($db->emailExist($Email))
        {
            $EmailError = "Email Already Exist";
        }
        else
        {
            $ShiftText = implode(", ", $Shift);
            if($db->createStaff($Name, $Dob, $Gender, $Phone, $Department, $Designation, $ShiftText, $Salary, $Email, $UserName, $Password))
            {
                header("Location: Staff_Login.php");
                exit();
            }
            else
            {
                $UserNameError = "Registration Failed, try again";
            }
        }
    }
}

if($Page == "login" && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";

    if($UserName == "")
    {
        $UserNameError = "Username Is Required";
    }
    if($Password == "")
    {
        $PasswordError = "Password Is Required";
    }

    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();
        $User = $db->loginUser($UserName, $Password);

        if($User)
        {
            $Staff = $db->getStaff($User["id"]);
            if($Staff)
            {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["user_id"] = $User["id"];
                $_SESSION["stuff_id"] = $Staff["stuffId"];
                $_SESSION["username"] = $User["username"];

                header("Location: Staff_Welcome.php");
                exit();
            }
            else
            {
                $LoginError = "This account is not a staff account";
            }
        }
        else
        {
            $LoginError = "Invalid Username or Password";
        }
    }
}
?>