<?php
require_once __DIR__ . "/../models/db.php";

function validateName($CustomerName)
{
    if($CustomerName=="")
        {
            return "Name is Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $CustomerName))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return"";
}

function validateDOB($DOB)
{
    if($DOB=="")
        {
            return "Date of Birth is Required";
        }
    if(strtotime($DOB) === false || strtotime($DOB) > time())
        {
            return "Enter a Valid Date of Birth";
        }
    return"";
}

function validateGender($Gender)
{
    if($Gender=="")
        {
            return "Gender is Required";
        }
    if($Gender != "Male" && $Gender != "Female")
        {
            return "Select a Valid Gender";
        }
    return"";
}

function validateCustomerPhone($CustomerPhone)
{
    if($CustomerPhone == "")
      {
         return "Phone Number Required";
      }

    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $CustomerPhone))
      {
          return "Enter a valid Bangladeshi number";
      }

    return "";
}

function validateAddress($Address)
{
    if($Address=="")
        {
            return "Address is Required";
        }
    return "";
}

function validateFile()
{
    if(!isset($_FILES["file"]) || $_FILES["file"]["error"] == UPLOAD_ERR_NO_FILE)
      {
          return "Medical History File Required";
      }

    if($_FILES["file"]["error"] != UPLOAD_ERR_OK)
      {
          return "File Upload Failed";
      }

    $FileType = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));

    if(!in_array($FileType, ["pdf", "jpg", "jpeg", "png"]))
      {
          return "Only PDF, JPG, JPEG and PNG files are allowed";
      }

    if($_FILES["file"]["size"] > 5 * 1024 * 1024)
      {
          return "File size must be less than 5 MB";
      }

    return "";
}

function validateCitizen($Citizen)
{
    if($Citizen == "")
      {
          return "Citizenship Required";
      }

    $Countries = ["BD", "IND", "PAK", "USA", "UK", "AUS", "JP", "CN",
                  "MR", "SA", "SG", "TH", "CA", "FR", "GE", "SK",
                  "MAL", "UAE"];

    if(!in_array($Citizen, $Countries))
      {
          return "Select a Valid Country";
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


function uploadFile()
{
    $UploadDir = __DIR__ . "/../uploads/";

    if(!is_dir($UploadDir))
      {
          mkdir($UploadDir, 0777, true);
      }

    $FileName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["file"]["name"]));

    if(move_uploaded_file($_FILES["file"]["tmp_name"], $UploadDir . $FileName))
      {
          return "uploads/" . $FileName;
      }

    return "";
}

$CustomerName = $CustomerPhone = $Email = $UserName = $Password = "";
$DOB = $Gender = $Address = $Citizen = "";


$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";
$DOBError = $GenderError = $AddressError = $CitizenError = $FileError = "";

if(isset($_POST["checkUser"]))
{
    $UserName = trim($_POST["username"] ?? "");

    $UserNameError = validateUserName($UserName);

    if($UserNameError == "")
    {
        $db = new Database();

        if($db->userExist($UserName, ""))
        {
            $UserNameError = "Username Exist";
        }
    }

    echo $UserNameError == ""
        ? "<span class='success'>Username Available</span>"
        : $UserNameError;

    exit();
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    
    $CustomerName = trim($_POST["CustomerName"] ?? "");
    $DOB = trim($_POST["DOB"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $CustomerPhone = trim($_POST["CustomerPhone"] ?? "");
    $Address = trim($_POST["Address"] ?? "");
    $Citizen = $_POST["Citizen"] ?? "";
    $UserName = trim($_POST["username"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";


    $NameError = validateName($CustomerName);
    $DOBError = validateDOB($DOB);
    $GenderError = validateGender($Gender);
    $PhoneError = validateCustomerPhone($CustomerPhone);
    $AddressError = validateAddress($Address);
    $FileError = validateFile();
    $CitizenError = validateCitizen($Citizen);
    $UserNameError = validateUserName($UserName);
    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);


    if($NameError == "" && $DOBError == "" && $GenderError == "" &&
       $PhoneError == "" && $AddressError == "" && $FileError == "" &&
       $CitizenError == "" && $UserNameError == "" &&
       $EmailError == "" && $PasswordError == "")
    {
        $db = new Database();

        if($db->userExist($UserName, $Email))
            {
                $UserNameError = "Username or Email Already Exist";
            }
        else
            {
                $FilePath = uploadFile();

                if($FilePath == "")
                    {
                        $FileError = "File Upload Failed, try again";
                    }
                else if($db->createUser($CustomerName, $DOB, $Gender, $CustomerPhone, $Address,
                                        $FilePath, $Citizen, $UserName, $Email, $Password))
                    {
                        header("Location: CustomerLogin.php");
                        exit();
                    }
                else
                    {
                        
                        unlink(__DIR__ . "/../" . $FilePath);
                        $UserNameError = "Registration Failed, try again";
                    }
            }
    }
}

?>